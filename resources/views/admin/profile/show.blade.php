@extends('layouts.admin')
@section('title', 'Mon profil')
@section('page-title', 'Mon profil')
@section('eyebrow', 'Compte administrateur')

@section('content')
<div class="grid max-w-4xl gap-6 lg:grid-cols-[1fr_2fr]">
    <section class="relative overflow-hidden rounded-2xl bg-[#292a24] p-6 text-white">
        <div class="honeycomb-dense pointer-events-none absolute inset-0 opacity-20"></div>
        <div class="relative flex flex-col items-center text-center">
            <x-user-avatar :name="$user->name" size="xl" />
            <h2 class="mt-5 font-['Fraunces'] text-2xl font-bold">{{ $user->name }}</h2>
            <p class="mt-1 text-sm text-stone-300">{{ $user->email }}</p>
        </div>
        <dl class="relative mt-8 space-y-3 text-sm">
            <div class="flex items-center justify-between border-t border-white/10 pt-3">
                <dt class="text-stone-400">Rôle</dt>
                <dd class="font-semibold text-[#efc66e]">Administrateur</dd>
            </div>
            <div class="flex items-center justify-between border-t border-white/10 pt-3">
                <dt class="text-stone-400">Statut</dt>
                <dd class="font-semibold">{{ ucfirst($user->status) }}</dd>
            </div>
        </dl>
    </section>

    <form method="POST" action="{{ route('admin.profile.update') }}" class="space-y-5 rounded-2xl border border-[#ded8cb] bg-white p-6">
        @csrf
        @method('PATCH')
        <h2 class="font-['Fraunces'] text-xl font-bold">Informations autorisées</h2>
        <label class="block text-sm font-semibold">Nom
            <input name="name" value="{{ old('name', $user->name) }}" required class="mt-2 w-full rounded-lg border border-[#ddd6c8] px-4 py-3 font-normal">
        </label>
        <label class="block text-sm font-semibold">Téléphone
            <input name="phone" value="{{ old('phone', $user->phone) }}" class="mt-2 w-full rounded-lg border border-[#ddd6c8] px-4 py-3 font-normal">
        </label>
        <label class="block text-sm font-semibold text-stone-500">Email / login
            <input value="{{ $user->email }}" disabled class="mt-2 w-full rounded-lg border border-[#ddd6c8] bg-stone-50 px-4 py-3 font-normal">
        </label>
        <p class="rounded-lg bg-amber-50 p-3 text-xs text-amber-800">Le rôle, le statut et le login ne sont pas modifiables depuis cette page.</p>
        <button class="rounded-lg bg-[#b37a1b] px-5 py-3 text-sm font-semibold text-white">Mettre à jour</button>
    </form>
</div>
@endsection
