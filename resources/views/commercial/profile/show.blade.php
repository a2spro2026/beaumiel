@extends('layouts.commercial')

@section('title', 'Mon profil')
@section('page-title', 'Mon profil')
@section('eyebrow', 'Compte')

@section('content')
    @php
        $initials = collect(explode(' ', $user->name))
            ->filter()
            ->take(2)
            ->map(fn ($part) => mb_strtoupper(mb_substr($part, 0, 1)))
            ->implode('');
    @endphp

    <div class="grid max-w-4xl gap-6 lg:grid-cols-[280px_1fr]">
        <aside class="h-fit rounded-2xl border border-[#e2dac8] bg-[#1c2d22] p-6 text-center text-[#fff7e5] shadow-sm">
            <span class="mx-auto flex size-20 items-center justify-center rounded-full bg-[#d99a24] font-['Fraunces'] text-2xl font-bold text-[#263126]">{{ $initials }}</span>
            <h2 class="mt-4 font-['Fraunces'] text-xl font-bold">{{ $user->name }}</h2>
            <p class="mt-1 text-sm text-[#cfc4a9]">{{ $user->email }}</p>
            <div class="mt-5 flex justify-center gap-2">
                <span class="rounded-full bg-white/10 px-3 py-1 text-xs font-semibold">Commercial</span>
                <span class="rounded-full px-3 py-1 text-xs font-semibold {{ $user->status === 'actif' ? 'bg-emerald-400/20 text-emerald-200' : 'bg-red-400/20 text-red-200' }}">
                    {{ ucfirst($user->status) }}
                </span>
            </div>
        </aside>

        <section class="rounded-2xl border border-[#e2dac8] bg-white p-6 shadow-sm">
            <div class="mb-6">
                <h2 class="font-['Fraunces'] text-xl font-bold">Informations personnelles</h2>
                <p class="mt-1 text-sm text-stone-500">Vous pouvez modifier votre nom et votre téléphone uniquement.</p>
            </div>

            <form method="POST" action="{{ route('commercial.profile.update') }}" class="space-y-5">
                @csrf
                @method('PATCH')

                <label class="block text-sm font-semibold">
                    Nom complet
                    <input name="name" value="{{ old('name', $user->name) }}" required class="mt-2 w-full rounded-xl border border-[#dcd4c2] px-4 py-3 font-normal outline-none focus:border-[#b97812] focus:ring-2 focus:ring-amber-100">
                </label>

                <label class="block text-sm font-semibold">
                    Téléphone
                    <input name="phone" value="{{ old('phone', $user->phone) }}" class="mt-2 w-full rounded-xl border border-[#dcd4c2] px-4 py-3 font-normal outline-none focus:border-[#b97812] focus:ring-2 focus:ring-amber-100">
                </label>

                <label class="block text-sm font-semibold">
                    Email / login
                    <input value="{{ $user->email }}" disabled class="mt-2 w-full cursor-not-allowed rounded-xl border border-[#e4ded0] bg-[#f6f3ec] px-4 py-3 font-normal text-stone-500">
                    <span class="mt-1 block text-xs font-normal text-stone-400">L’email de connexion ne peut pas être modifié depuis cet espace.</span>
                </label>

                <div class="grid gap-4 sm:grid-cols-2">
                    <div class="rounded-xl bg-[#f8f4e9] p-4 text-sm">
                        <p class="text-stone-500">Rôle</p>
                        <p class="mt-1 font-semibold">Commercial</p>
                    </div>
                    <div class="rounded-xl bg-[#f8f4e9] p-4 text-sm">
                        <p class="text-stone-500">Statut du compte</p>
                        <p class="mt-1 font-semibold">{{ ucfirst($user->status) }}</p>
                    </div>
                </div>

                <button type="submit" class="rounded-xl bg-[#b97812] px-5 py-3 text-sm font-semibold text-white hover:bg-[#925b0c]">
                    Enregistrer les modifications
                </button>
            </form>
        </section>
    </div>
@endsection
