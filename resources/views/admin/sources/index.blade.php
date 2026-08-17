@extends('layouts.admin')
@section('title','Sources')
@section('page-title','Sources / Origines')
@section('eyebrow','Catalogue')
@section('content')
<div class="mb-5 flex gap-3"><form class="flex flex-1 gap-2"><input name="search" value="{{ request('search') }}" placeholder="Nom, région, plante" class="min-w-0 flex-1 rounded-lg border border-[#ddd6c8] px-3 py-2.5 text-sm"><button class="rounded-lg bg-[#292a24] px-4 py-2.5 text-sm font-semibold text-white">Rechercher</button></form><a href="{{ route('admin.sources.create') }}" class="rounded-lg bg-[#b37a1b] px-4 py-2.5 text-sm font-semibold text-white">+ Source</a></div>
@if($sources->isEmpty())<x-empty-state title="Aucune source" message="Aucune origine trouvée."/>@else<div class="grid gap-4 md:grid-cols-2 xl:grid-cols-3">@foreach($sources as $source)<a href="{{ route('admin.sources.show',$source) }}" class="rounded-xl border border-[#ded8cb] bg-white p-5 shadow-sm transition hover:-translate-y-0.5"><div class="flex justify-between"><h2 class="font-['Fraunces'] text-xl font-bold">{{ $source->name }}</h2><span class="rounded-full bg-stone-100 px-2 py-1 text-xs">{{ ucfirst($source->status) }}</span></div><p class="mt-2 text-sm text-stone-500">{{ $source->region?:'Région non renseignée' }} · {{ $source->plant?:'Plante non renseignée' }}</p><p class="mt-4 text-xs font-semibold text-[#8a5b10]">{{ $source->products_count }} produit(s)</p></a>@endforeach</div><div class="mt-4">{{ $sources->links() }}</div>@endif
@endsection
