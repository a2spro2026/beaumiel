<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ProductFormat;
use App\Models\Source;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:255'],
            'source_id' => ['nullable', 'exists:sources,id'],
            'status' => ['nullable', 'in:actif,inactif,archive'],
        ]);

        $products = Product::query()
            ->with([
                'source:id,name',
                'images' => fn ($query) => $query->orderByDesc('is_primary')->orderBy('sort_order'),
            ])
            ->withCount('formats')
            ->withSum('formats as stock_total', 'stock_quantity');

        if ($search = $filters['search'] ?? null) {
            $products->where('name', 'like', "%{$search}%");
        }
        if ($sourceId = $filters['source_id'] ?? null) {
            $products->where('source_id', $sourceId);
        }
        if ($status = $filters['status'] ?? null) {
            $products->where('status', $status);
        }

        return view('admin.products.index', [
            'products' => $products->latest()->paginate(15)->withQueryString(),
            'sources' => Source::query()->orderBy('name')->get(['id', 'name']),
        ]);
    }

    public function create(): View
    {
        return view('admin.products.form', [
            'product' => null,
            'format' => null,
            'nextSku' => ProductFormat::nextSku(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateProduct($request);

        $product = DB::transaction(function () use ($request, $validated) {
            $product = Product::query()->create([
                'source_id' => $this->resolveSource($validated['source'])->id,
                'name' => $validated['name'],
                'description' => $validated['description'] ?? null,
                'status' => 'actif',
            ]);

            $product->formats()->create([
                'sku' => ProductFormat::nextSku(),
                'label' => $this->weightLabel($validated['weight']),
                'price' => $validated['price'],
                'stock_quantity' => $validated['stock_quantity'],
                'stock_threshold' => 3,
                'is_available' => true,
                'status' => 'actif',
            ]);

            $this->storeImage($request, $product);

            return $product;
        });

        return redirect()->route('admin.products.index')
            ->with('success', 'Le produit a été créé.');
    }

    public function show(Product $product): View
    {
        return view('admin.products.show', [
            'product' => $product->load(['source', 'images', 'formats' => fn ($query) => $query->orderBy('label')]),
        ]);
    }

    public function edit(Product $product): View
    {
        return view('admin.products.form', [
            'product' => $product->load(['images', 'source']),
            'format' => $product->formats()->orderBy('id')->first(),
            'nextSku' => null,
        ]);
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        $validated = $this->validateProduct($request, $product);

        DB::transaction(function () use ($request, $product, $validated) {
            $product->update([
                'source_id' => $this->resolveSource($validated['source'])->id,
                'name' => $validated['name'],
                'description' => $validated['description'] ?? null,
            ]);

            $format = $product->formats()->orderBy('id')->first();
            $payload = [
                'sku' => $format?->sku ?: ProductFormat::nextSku(),
                'label' => $this->weightLabel($validated['weight']),
                'price' => $validated['price'],
                'stock_quantity' => $validated['stock_quantity'],
                'is_available' => true,
                'status' => 'actif',
            ];

            if ($format) {
                $format->update($payload);
            } else {
                $product->formats()->create([
                    ...$payload,
                    'stock_threshold' => 3,
                ]);
            }

            $this->storeImage($request, $product);
        });

        return redirect()->route('admin.products.index')
            ->with('success', 'Le produit a été mis à jour.');
    }

    public function archive(Product $product): RedirectResponse
    {
        $product->update(['status' => 'archive']);
        $product->delete();

        return redirect()->route('admin.products.index')
            ->with('success', 'Le produit a été archivé. Les anciennes commandes restent intactes.');
    }

    public function hide(Product $product): RedirectResponse
    {
        $hidden = $product->status === 'actif';
        $product->update(['status' => $hidden ? 'inactif' : 'actif']);

        return back()->with('success', $hidden
            ? 'Le produit a été masqué de la vitrine.'
            : 'Le produit est de nouveau visible sur la vitrine.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validateProduct(Request $request, ?Product $product = null): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'source' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:5000'],
            'weight' => ['required', 'string', 'max:255'],
            'price' => ['required', 'numeric', 'min:0', 'max:9999999999999.99'],
            'stock_quantity' => ['required', 'integer', 'min:0'],
            'image' => ['nullable', 'image', 'max:4096'],
        ], [], [
            'name' => 'titre',
            'source' => 'source',
            'weight' => 'poids',
            'price' => 'prix',
            'stock_quantity' => 'qté en stock',
            'image' => 'image',
        ]);
    }

    private function resolveSource(string $name): Source
    {
        $name = trim($name);
        $source = Source::query()
            ->whereRaw('lower(name) = ?', [mb_strtolower($name)])
            ->first();

        if ($source) {
            if ($source->status !== 'actif') {
                $source->update(['status' => 'actif']);
            }

            return $source;
        }

        return Source::query()->create([
            'name' => $name,
            'status' => 'actif',
        ]);
    }

    private function weightLabel(string $weight): string
    {
        $weight = trim($weight);

        return preg_match('/^\d+([.,]\d+)?$/', $weight) === 1
            ? $weight.' g'
            : $weight;
    }

    private function storeImage(Request $request, Product $product): void
    {
        if (! $request->hasFile('image')) {
            return;
        }

        $product->images()->create([
            'path' => $request->file('image')->store('products', 'public'),
            'sort_order' => $product->images()->count(),
            'is_primary' => $product->images()->doesntExist(),
        ]);
    }
}
