@extends('layouts.admin')
@section('title', $commercial ? 'Modifier le commercial' : 'Nouveau commercial')
@section('page-title', $commercial ? 'Modifier le commercial' : 'Nouveau commercial')
@section('eyebrow', 'Commerciaux')
@section('content')
<form method="POST" action="{{ $commercial ? route('admin.commercials.update',$commercial) : route('admin.commercials.store') }}" class="max-w-2xl space-y-5 rounded-xl border border-[#ded8cb] bg-white p-6 shadow-sm">
@csrf @if($commercial) @method('PUT') @endif
<div class="grid gap-4 md:grid-cols-2">
<label class="text-sm font-semibold">Nom *<input name="name" value="{{ old('name',$commercial?->name) }}" required class="mt-2 w-full rounded-lg border border-[#ddd6c8] px-4 py-3 font-normal"></label>
<label class="text-sm font-semibold">Email / login *<input type="email" name="email" value="{{ old('email',$commercial?->email) }}" required class="mt-2 w-full rounded-lg border border-[#ddd6c8] px-4 py-3 font-normal"></label>
<label class="text-sm font-semibold">Téléphone<input name="phone" value="{{ old('phone',$commercial?->phone) }}" class="mt-2 w-full rounded-lg border border-[#ddd6c8] px-4 py-3 font-normal"></label>
<label class="text-sm font-semibold">Statut *<select name="status" class="mt-2 w-full rounded-lg border border-[#ddd6c8] px-4 py-3 font-normal"><option value="actif" @selected(old('status',$commercial?->status??'actif')==='actif')>Actif</option><option value="suspendu" @selected(old('status',$commercial?->status)==='suspendu')>Suspendu</option></select></label>
<label class="text-sm font-semibold">Mot de passe {{ $commercial?'(laisser vide pour conserver)':'*' }}<input type="password" name="password" @required(!$commercial) class="mt-2 w-full rounded-lg border border-[#ddd6c8] px-4 py-3 font-normal"></label>
<label class="text-sm font-semibold">Confirmation<input type="password" name="password_confirmation" @required(!$commercial) class="mt-2 w-full rounded-lg border border-[#ddd6c8] px-4 py-3 font-normal"></label>
</div>
<p class="rounded-lg bg-amber-50 p-3 text-xs text-amber-800">Le rôle est fixé à « commercial ». Aucun mot de passe n’est enregistré en clair.</p>
<div class="flex gap-2"><button class="rounded-lg bg-[#b37a1b] px-5 py-3 text-sm font-semibold text-white">Enregistrer</button><a href="{{ route('admin.commercials.index') }}" class="rounded-lg border border-[#ddd6c8] px-5 py-3 text-sm font-semibold">Annuler</a></div>
</form>
@endsection
