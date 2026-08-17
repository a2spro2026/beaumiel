<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Source;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SourceController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:255'],
            'status' => ['nullable', 'in:actif,archive'],
        ]);

        $sources = Source::query()->withCount('products');

        if ($search = $filters['search'] ?? null) {
            $sources->where(fn ($query) => $query
                ->where('name', 'like', "%{$search}%")
                ->orWhere('region', 'like', "%{$search}%")
                ->orWhere('plant', 'like', "%{$search}%"));
        }
        if ($status = $filters['status'] ?? null) {
            $sources->where('status', $status);
        }

        return view('admin.sources.index', [
            'sources' => $sources->orderBy('name')->paginate(15)->withQueryString(),
        ]);
    }

    public function create(): View
    {
        return view('admin.sources.form', ['source' => null]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateSource($request);
        if ($request->hasFile('image')) {
            $validated['image_path'] = $request->file('image')->store('sources', 'public');
        }
        unset($validated['image']);

        $source = Source::query()->create($validated);

        return redirect()->route('admin.sources.show', $source)
            ->with('success', 'La source a été créée.');
    }

    public function show(Source $source): View
    {
        return view('admin.sources.show', [
            'source' => $source->load(['products' => fn ($query) => $query->withCount('formats')]),
        ]);
    }

    public function edit(Source $source): View
    {
        return view('admin.sources.form', compact('source'));
    }

    public function update(Request $request, Source $source): RedirectResponse
    {
        $validated = $this->validateSource($request);
        if ($request->hasFile('image')) {
            $validated['image_path'] = $request->file('image')->store('sources', 'public');
        }
        unset($validated['image']);
        $source->update($validated);

        return redirect()->route('admin.sources.show', $source)
            ->with('success', 'La source a été mise à jour.');
    }

    public function archive(Source $source): RedirectResponse
    {
        $source->update(['status' => 'archive']);

        return back()->with('success', 'La source a été archivée.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validateSource(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'region' => ['nullable', 'string', 'max:255'],
            'plant' => ['nullable', 'string', 'max:255'],
            'harvest_period' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:5000'],
            'characteristics' => ['nullable', 'string', 'max:5000'],
            'status' => ['required', 'in:actif,archive'],
            'image' => ['nullable', 'image', 'max:4096'],
        ]);
    }
}
