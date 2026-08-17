@extends('layouts.admin')
@section('title', $product ? 'Modifier produit' : 'Ajouter produit')
@section('page-title', $product ? 'Modifier produit' : 'Ajouter produit')
@section('eyebrow', 'Catalogue')

@section('content')
@php
    $weight = old('weight', $format?->label);
@endphp
<div class="mx-auto max-w-3xl overflow-hidden rounded-2xl border border-[#ded8cb] bg-white shadow-sm">
    <div class="flex items-center justify-between border-b border-[#eee8dd] bg-[#f8f5ed] px-6 py-4">
        <div>
            <p class="text-[10px] font-bold uppercase tracking-[.18em] text-[#9a6816]">Catalogue</p>
            <h2 class="font-['Fraunces'] text-xl font-bold">{{ $product ? 'Modifier produit' : 'Ajouter produit' }}</h2>
        </div>
        <a href="{{ route('admin.products.index') }}" class="rounded-lg border border-[#ddd6c8] px-4 py-2 text-sm font-semibold text-stone-600 hover:bg-white">Fermer</a>
    </div>

    <form method="POST" enctype="multipart/form-data" action="{{ $product ? route('admin.products.update', $product) : route('admin.products.store') }}" class="space-y-5 p-6">
        @csrf
        @if ($product)
            @method('PUT')
        @endif

        <div class="grid gap-4 sm:grid-cols-2">
            <label class="text-sm font-semibold">
                Réf
                <input value="{{ $format?->sku ?? $nextSku }}" readonly class="mt-2 w-full rounded-lg border border-[#ddd6c8] bg-[#f8f5ed] px-4 py-3 font-normal tracking-wide text-[#8a5b10]">
            </label>
            <label class="text-sm font-semibold">
                Titre *
                <input name="name" value="{{ old('name', $product?->name) }}" required class="mt-2 w-full rounded-lg border border-[#ddd6c8] px-4 py-3 font-normal" placeholder="Miel au citron">
            </label>
        </div>

        <label class="block text-sm font-semibold">
            Source *
            <input name="source" value="{{ old('source', $product?->source?->name) }}" required class="mt-2 w-full rounded-lg border border-[#ddd6c8] px-4 py-3 font-normal" placeholder="Fleurs d’oranger, Thym de l’Atlas…">
        </label>

        <label class="block text-sm font-semibold">
            Description
            <textarea name="description" rows="4" class="mt-2 w-full rounded-lg border border-[#ddd6c8] px-4 py-3 font-normal" placeholder="Présentation du miel">{{ old('description', $product?->description) }}</textarea>
        </label>

        <div class="grid gap-4 sm:grid-cols-3">
            <label class="text-sm font-semibold">
                Poids *
                <input name="weight" value="{{ $weight }}" required class="mt-2 w-full rounded-lg border border-[#ddd6c8] px-4 py-3 font-normal" placeholder="250 g">
            </label>
            <label class="text-sm font-semibold">
                Prix *
                <input type="number" step="0.01" min="0" name="price" value="{{ old('price', $format?->price) }}" required class="mt-2 w-full rounded-lg border border-[#ddd6c8] px-4 py-3 font-normal" placeholder="0.00">
            </label>
            <label class="text-sm font-semibold">
                Qté en stock *
                <input type="number" min="0" name="stock_quantity" value="{{ old('stock_quantity', $format?->stock_quantity ?? 0) }}" required class="mt-2 w-full rounded-lg border border-[#ddd6c8] px-4 py-3 font-normal" placeholder="0">
            </label>
        </div>

        <label class="block text-sm font-semibold">
            Importer
            <input type="file" name="image" accept="image/*" class="mt-2 block w-full rounded-lg border border-[#ddd6c8] bg-[#faf8f2] px-4 py-3 font-normal file:mr-4 file:rounded-md file:border-0 file:bg-[#b37a1b] file:px-4 file:py-2 file:text-sm file:font-semibold file:text-white">
            <span class="mt-1 block text-xs font-normal text-stone-500">Photo du produit (JPG, PNG — 4 Mo max.)</span>
        </label>

        @if ($product?->images?->isNotEmpty())
            <div class="grid grid-cols-4 gap-2">
                @foreach ($product->images as $image)
                    <img src="{{ Storage::url($image->path) }}" alt="" class="aspect-square rounded-lg object-cover">
                @endforeach
            </div>
        @endif

        <div class="flex flex-wrap justify-end gap-3 border-t border-[#eee8dd] pt-5">
            <a href="{{ route('admin.products.index') }}" class="rounded-lg border border-[#ddd6c8] px-5 py-3 text-sm font-semibold text-stone-600 hover:bg-[#f8f5ed]">Fermer</a>
            <button type="submit" class="rounded-lg bg-[#b37a1b] px-5 py-3 text-sm font-semibold text-white hover:bg-[#9a6816]">Valider</button>
        </div>
    </form>
</div>
@endsection
