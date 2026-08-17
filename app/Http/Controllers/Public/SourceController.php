<?php

namespace App\Http\Controllers\Public;

use App\Models\Source;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class SourceController extends StorefrontController
{
    public function index(): View
    {
        $sources = Source::query()
            ->publiclyVisible()
            ->withCount(['products as public_products_count' => fn (Builder $query) => $query->publiclyVisible()])
            ->orderBy('name')
            ->paginate(9);

        return $this->render('public.sources.index', compact('sources'));
    }

    public function show(string $slug): View|RedirectResponse
    {
        $source = Source::query()
            ->publiclyVisible()
            ->with(['products' => fn ($query) => $query
                ->publiclyVisible()
                ->with([
                    'source:id,name,region',
                    'images',
                    'formats' => fn ($format) => $format
                        ->where('status', 'actif')
                        ->where('is_available', true)
                        ->orderBy('price'),
                ])])
            ->findOrFail($this->idFromSlug($slug));

        if ($slug !== $source->publicSlug()) {
            return redirect()->route('public.sources.show', $source->publicSlug(), 301);
        }

        return $this->render('public.sources.show', compact('source'));
    }

    private function idFromSlug(string $slug): int
    {
        abort_unless(preg_match('/^(\d+)(?:-|$)/', $slug, $matches) === 1, 404);

        return (int) $matches[1];
    }
}
