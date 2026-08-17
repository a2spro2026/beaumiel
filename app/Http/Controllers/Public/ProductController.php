<?php

namespace App\Http\Controllers\Public;

use App\Models\Product;
use App\Models\Source;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ProductController extends StorefrontController
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'source' => ['nullable', 'integer', 'exists:sources,id'],
            'availability' => ['nullable', Rule::in(['available', 'limited', 'out'])],
        ]);

        $products = Product::query()
            ->publiclyVisible()
            ->with([
                'source:id,name,region',
                'images',
                'formats' => fn ($query) => $query
                    ->where('status', 'actif')
                    ->where('is_available', true)
                    ->orderBy('price'),
            ]);

        if ($search = $filters['search'] ?? null) {
            $products->where(fn (Builder $query) => $query
                ->where('name', 'like', "%{$search}%")
                ->orWhere('description_ar', 'like', "%{$search}%")
                ->orWhereHas('source', fn (Builder $source) => $source->where('name', 'like', "%{$search}%")));
        }
        if ($sourceId = $filters['source'] ?? null) {
            $products->where('source_id', $sourceId);
        }

        match ($filters['availability'] ?? null) {
            'available' => $products->whereHas('formats', fn (Builder $format) => $format
                ->where('status', 'actif')->where('is_available', true)
                ->whereColumn('stock_quantity', '>', 'stock_threshold')),
            'limited' => $products->whereHas('formats', fn (Builder $format) => $format
                ->where('status', 'actif')->where('is_available', true)
                ->where('stock_quantity', '>', 0)
                ->whereColumn('stock_quantity', '<=', 'stock_threshold')),
            'out' => $products->whereDoesntHave('formats', fn (Builder $format) => $format
                ->where('status', 'actif')->where('is_available', true)
                ->where('stock_quantity', '>', 0)),
            default => null,
        };

        return $this->render('public.products.index', [
            'products' => $products->latest()->paginate(9)->withQueryString(),
            'sources' => Source::query()->publiclyVisible()->orderBy('name')->get(['id', 'name']),
        ]);
    }

    public function show(string $slug): View|RedirectResponse
    {
        $product = Product::query()
            ->publiclyVisible()
            ->with([
                'source',
                'images',
                'formats' => fn ($query) => $query
                    ->where('status', 'actif')
                    ->where('is_available', true)
                    ->orderBy('price'),
            ])
            ->findOrFail($this->idFromSlug($slug));

        if ($slug !== $product->publicSlug()) {
            return redirect()->route('public.products.show', $product->publicSlug(), 301);
        }

        $relatedProducts = Product::query()
            ->publiclyVisible()
            ->where('source_id', $product->source_id)
            ->where('id', '!=', $product->id)
            ->with([
                'source:id,name,region',
                'images',
                'formats' => fn ($query) => $query
                    ->where('status', 'actif')
                    ->where('is_available', true)
                    ->orderBy('price'),
            ])
            ->limit(3)
            ->get();

        return $this->render('public.products.show', compact('product', 'relatedProducts'));
    }

    private function idFromSlug(string $slug): int
    {
        abort_unless(preg_match('/^(\d+)(?:-|$)/', $slug, $matches) === 1, 404);

        return (int) $matches[1];
    }
}
