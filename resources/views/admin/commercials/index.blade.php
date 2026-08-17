@extends('layouts.admin')
@section('title', 'Commerciaux')
@section('page-title', 'Commerciaux')
@section('eyebrow', 'Équipe commerciale')
@section('content')
<div class="mb-5 flex flex-col justify-between gap-3 md:flex-row">
    <form class="flex flex-1 flex-wrap gap-2"><input name="search" value="{{ request('search') }}" placeholder="Nom, email, téléphone" class="min-w-64 flex-1 rounded-lg border border-[#ddd6c8] px-3 py-2.5 text-sm"><select name="status" class="rounded-lg border border-[#ddd6c8] px-3 py-2.5 text-sm"><option value="">Tous statuts</option><option value="actif" @selected(request('status')==='actif')>Actif</option><option value="suspendu" @selected(request('status')==='suspendu')>Suspendu</option></select><button class="rounded-lg bg-[#292a24] px-4 py-2.5 text-sm font-semibold text-white">Filtrer</button></form>
    <a href="{{ route('admin.commercials.create') }}" class="rounded-lg bg-[#b37a1b] px-4 py-2.5 text-center text-sm font-semibold text-white">+ Nouveau commercial</a>
</div>
@if($commercials->isEmpty())<x-empty-state title="Aucun commercial" message="Aucun compte commercial ne correspond à la recherche." />
@else<div class="overflow-hidden rounded-xl border border-[#ded8cb] bg-white"><div class="overflow-x-auto"><table class="min-w-[1050px] w-full text-sm"><thead class="bg-[#f8f5ed] text-left text-xs uppercase text-stone-500"><tr><th class="px-4 py-3">Commercial</th><th class="px-4 py-3">Statut</th><th class="px-4 py-3 text-right">Clients</th><th class="px-4 py-3 text-right">Commandes</th><th class="px-4 py-3 text-right">Ventes</th><th class="px-4 py-3 text-right">Encaissé</th><th class="px-4 py-3 text-right">Reste</th><th></th></tr></thead><tbody class="divide-y divide-[#eee8dd]">
@foreach($commercials as $commercial) @php($sales=(float)($commercial->sales_total??0)) @php($paid=(float)($commercial->paid_total??0))
<tr><td class="px-4 py-3"><strong>{{ $commercial->name }}</strong><small class="block text-stone-500">{{ $commercial->email }} · {{ $commercial->phone }}</small></td><td class="px-4 py-3"><span class="rounded-full px-2.5 py-1 text-xs font-semibold {{ $commercial->status==='actif'?'bg-emerald-100 text-emerald-800':'bg-red-100 text-red-800' }}">{{ ucfirst($commercial->status) }}</span></td><td class="px-4 py-3 text-right">{{ $commercial->clients_count }}</td><td class="px-4 py-3 text-right">{{ $commercial->orders_count }}</td><td class="px-4 py-3 text-right font-semibold">{{ number_format($sales,2,',',' ') }} DH</td><td class="px-4 py-3 text-right text-emerald-700">{{ number_format($paid,2,',',' ') }} DH</td><td class="px-4 py-3 text-right">{{ number_format(max(0,$sales-$paid),2,',',' ') }} DH</td><td class="px-4 py-3 text-right"><a href="{{ route('admin.commercials.show',$commercial) }}" class="font-semibold text-[#8a5b10]">Voir</a></td></tr>
@endforeach</tbody></table></div></div><div class="mt-4">{{ $commercials->links() }}</div>@endif
@endsection
