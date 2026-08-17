@extends('layouts.admin')
@section('title',$client?'Modifier client':'Nouveau client')
@section('page-title',$client?'Modifier le client':'Nouveau client')
@section('eyebrow','Clients')
@section('content')
<form method="POST" action="{{ $client?route('admin.clients.update',$client):route('admin.clients.store') }}" class="max-w-3xl space-y-5 rounded-xl border border-[#ded8cb] bg-white p-6">@csrf @if($client)@method('PUT')@endif
<div class="grid gap-4 md:grid-cols-2">
<label class="text-sm font-semibold">Commercial principal *<select name="commercial_id" required class="mt-2 w-full rounded-lg border border-[#ddd6c8] px-4 py-3 font-normal">@foreach($commercials as $commercial)<option value="{{ $commercial->id }}" @selected((string)old('commercial_id',$client?->commercial_id)===(string)$commercial->id)>{{ $commercial->name }}{{ $commercial->status==='suspendu'?' (suspendu)':'' }}</option>@endforeach</select></label>
<label class="text-sm font-semibold">Nom *<input name="name" value="{{ old('name',$client?->name) }}" required class="mt-2 w-full rounded-lg border border-[#ddd6c8] px-4 py-3 font-normal"></label>
<label class="text-sm font-semibold">Téléphone *<input name="phone" value="{{ old('phone',$client?->phone) }}" required class="mt-2 w-full rounded-lg border border-[#ddd6c8] px-4 py-3 font-normal"></label>
<label class="text-sm font-semibold">Email<input type="email" name="email" value="{{ old('email',$client?->email) }}" class="mt-2 w-full rounded-lg border border-[#ddd6c8] px-4 py-3 font-normal"></label>
<label class="text-sm font-semibold">Ville<input name="city" value="{{ old('city',$client?->city) }}" class="mt-2 w-full rounded-lg border border-[#ddd6c8] px-4 py-3 font-normal"></label>
<label class="text-sm font-semibold">Adresse<input name="address" value="{{ old('address',$client?->address) }}" class="mt-2 w-full rounded-lg border border-[#ddd6c8] px-4 py-3 font-normal"></label>
<label class="text-sm font-semibold">Statut<select name="status" class="mt-2 w-full rounded-lg border border-[#ddd6c8] px-4 py-3 font-normal"><option value="actif" @selected(old('status',$client?->status??'actif')==='actif')>Actif</option><option value="archive" @selected(old('status',$client?->status)==='archive')>Archivé</option></select></label>
</div><label class="block text-sm font-semibold">Notes<textarea name="notes" rows="3" class="mt-2 w-full rounded-lg border border-[#ddd6c8] px-4 py-3 font-normal">{{ old('notes',$client?->notes) }}</textarea></label>
<p class="rounded-lg bg-amber-50 p-3 text-xs text-amber-800">Une réattribution change le commercial principal du client, sans modifier les anciennes commandes.</p>
<button class="rounded-lg bg-[#b37a1b] px-5 py-3 text-sm font-semibold text-white">Enregistrer</button>
</form>
@endsection
