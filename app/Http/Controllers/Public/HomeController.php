<?php

namespace App\Http\Controllers\Public;

use App\Models\Product;
use App\Models\Source;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\View\View;

class HomeController extends StorefrontController
{
    public function __invoke(): View
    {
        $sources = Source::query()
            ->publiclyVisible()
            ->withCount(['products as public_products_count' => fn (Builder $query) => $query->publiclyVisible()])
            ->latest()
            ->limit(4)
            ->get();

        $products = Product::query()
            ->publiclyVisible()
            ->with([
                'source:id,name,region',
                'images',
                'formats' => fn ($query) => $query
                    ->where('status', 'actif')
                    ->where('is_available', true)
                    ->orderBy('price'),
            ])
            ->withCount('images')
            ->orderByDesc('images_count')
            ->latest()
            ->limit(8)
            ->get();

        $heroImage = $products
            ->flatMap->images
            ->sortByDesc('is_primary')
            ->first()?->path
            ?? $sources->first(fn (Source $source) => filled($source->image_path))?->image_path;

        return $this->render('public.home', compact('sources', 'products', 'heroImage'));
    }
}
