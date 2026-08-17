@extends('layouts.admin')
@section('title', 'Produits')
@section('page-title', 'Produits')
@section('eyebrow', 'Catalogue')

@section('content')
<div class="mb-5 flex flex-col gap-3 lg:flex-row">
    <form class="grid flex-1 gap-2 sm:grid-cols-3">
        <input name="search" value="{{ request('search') }}" placeholder="Rechercher un produit" class="rounded-lg border border-[#ddd6c8] px-3 py-2.5 text-sm">
        <select name="source_id" class="rounded-lg border border-[#ddd6c8] px-3 py-2.5 text-sm">
            <option value="">Toutes origines</option>
            @foreach ($sources as $source)
                <option value="{{ $source->id }}" @selected((string) request('source_id') === (string) $source->id)>{{ $source->name }}</option>
            @endforeach
        </select>
        <button class="rounded-lg bg-[#292a24] px-4 py-2.5 text-sm font-semibold text-white">Filtrer</button>
    </form>
    <a href="{{ route('admin.products.create') }}" class="rounded-lg bg-[#b37a1b] px-4 py-2.5 text-center text-sm font-semibold text-white">Ajouter produit</a>
</div>

@if ($products->isEmpty())
    <x-empty-state title="Aucun produit" message="Aucun produit trouvé." />
@else
    <div class="overflow-hidden rounded-xl border border-[#ded8cb] bg-white">
        <div class="overflow-x-auto">
            <table class="min-w-[860px] w-full text-sm">
                <thead class="bg-[#f8f5ed] text-xs uppercase text-stone-500">
                    <tr>
                        <th class="px-4 py-3">Photo</th>
                        <th class="px-4 py-3">Produit</th>
                        <th class="px-4 py-3">Source</th>
                        <th class="px-4 py-3">Statut</th>
                        <th class="px-4 py-3">Formats</th>
                        <th class="px-4 py-3">Stock global</th>
                        <th class="px-4 py-3">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#eee8dd]">
                    @foreach ($products as $product)
                        @php($image = $product->images->first())
                        <tr>
                            <td class="px-4 py-3">
                                @if ($image)
                                    <img src="{{ Storage::url($image->path) }}" alt="{{ $product->name }}" class="mx-auto size-14 rounded-lg object-cover ring-1 ring-[#dca943]/25">
                                @else
                                    <span class="mx-auto flex size-14 items-center justify-center rounded-lg bg-[#f3ead4] text-[10px] font-semibold uppercase tracking-wide text-[#8a5b10]">—</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 font-semibold">{{ $product->name }}</td>
                            <td class="px-4 py-3">{{ $product->source?->name ?? '—' }}</td>
                            <td class="px-4 py-3">
                                <span class="rounded-full px-2 py-1 text-xs {{ $product->status === 'actif' ? 'bg-emerald-100 text-emerald-800' : 'bg-stone-100 text-stone-700' }}">{{ ucfirst($product->status) }}</span>
                            </td>
                            <td class="px-4 py-3">{{ $product->formats_count }}</td>
                            <td class="px-4 py-3 font-semibold">{{ (int) ($product->stock_total ?? 0) }}</td>
                            <td class="px-4 py-3">
                                <x-table-actions
                                    :view="route('admin.products.show', $product)"
                                    :edit="route('admin.products.edit', $product)"
                                    :hide="route('admin.products.hide', $product)"
                                    :hidden="$product->status !== 'actif'"
                                    :delete="route('admin.products.archive', $product)"
                                    delete-confirm="Supprimer ce produit ? Il sera retiré du catalogue, les anciennes commandes restent intactes."
                                />
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    <div class="mt-4">{{ $products->links() }}</div>
@endif
@endsection
