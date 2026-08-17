<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ProductFormat;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ProductFormatController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:255'],
            'product_id' => ['nullable', 'exists:products,id'],
            'status' => ['nullable', 'in:actif,archive'],
        ]);

        $formats = ProductFormat::query()->with('product:id,name');
        if ($search = $filters['search'] ?? null) {
            $formats->where(fn ($query) => $query
                ->where('label', 'like', "%{$search}%")
                ->orWhere('sku', 'like', "%{$search}%")
                ->orWhereHas('product', fn ($product) => $product->where('name', 'like', "%{$search}%")));
        }
        if ($productId = $filters['product_id'] ?? null) {
            $formats->where('product_id', $productId);
        }
        if ($status = $filters['status'] ?? null) {
            $formats->where('status', $status);
        }

        return view('admin.formats.index', [
            'formats' => $formats->latest()->paginate(20)->withQueryString(),
            'products' => Product::query()->orderBy('name')->get(['id', 'name']),
        ]);
    }

    public function create(Request $request): View
    {
        return view('admin.formats.form', [
            'format' => null,
            'products' => Product::query()->where('status', 'actif')->orderBy('name')->get(),
            'selectedProduct' => $request->integer('product_id'),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $format = ProductFormat::query()->create([
            ...$this->validateFormat($request),
            'stock_quantity' => 0,
            'is_available' => $request->boolean('is_available'),
        ]);

        return redirect()->route('admin.formats.index')
            ->with('success', "Le format {$format->label} a été créé.");
    }

    public function edit(ProductFormat $format): View
    {
        return view('admin.formats.form', [
            'format' => $format,
            'products' => Product::query()->orderBy('name')->get(),
            'selectedProduct' => $format->product_id,
        ]);
    }

    public function update(Request $request, ProductFormat $format): RedirectResponse
    {
        $format->update([
            ...$this->validateFormat($request, $format),
            'is_available' => $request->boolean('is_available'),
        ]);

        return redirect()->route('admin.formats.index')
            ->with('success', 'Le format a été mis à jour. Les prix historiques restent inchangés.');
    }

    public function archive(ProductFormat $format): RedirectResponse
    {
        $format->update(['status' => 'archive', 'is_available' => false]);
        $format->delete();

        return back()->with('success', 'Le format a été archivé.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validateFormat(Request $request, ?ProductFormat $format = null): array
    {
        return $request->validate([
            'product_id' => ['required', Rule::exists('products', 'id')->whereNull('deleted_at')],
            'label' => [
                'required', 'string', 'max:255',
                Rule::unique('product_formats')->where('product_id', $request->input('product_id'))->ignore($format),
            ],
            'sku' => ['nullable', 'string', 'max:255', Rule::unique('product_formats')->ignore($format)],
            'price' => ['required', 'numeric', 'min:0', 'max:9999999999999.99'],
            'stock_threshold' => ['required', 'integer', 'min:0'],
            'is_available' => ['nullable', 'boolean'],
            'status' => ['required', 'in:actif,archive'],
        ]);
    }
}
