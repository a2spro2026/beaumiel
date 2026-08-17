<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Espace commercial') — BEAUMIEL</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=fraunces:600,700|manrope:400,500,600,700" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="internal-space min-h-screen bg-[#f5f1e7] font-sans text-[#243127]">
    @php
        $user = auth()->user();
        $initials = collect(explode(' ', $user->name))
            ->filter()
            ->take(2)
            ->map(fn ($part) => mb_strtoupper(mb_substr($part, 0, 1)))
            ->implode('');
    @endphp

    <div id="mobile-overlay" class="fixed inset-0 z-30 hidden bg-black/40 backdrop-blur-sm lg:hidden"></div>

    <aside id="commercial-sidebar" class="fixed inset-y-0 left-0 z-40 flex w-72 -translate-x-full flex-col bg-[#19271e] text-[#f7efd9] shadow-2xl transition-transform duration-200 lg:translate-x-0">
        <div class="flex h-20 items-center justify-between border-b border-white/10 px-6">
            <a href="{{ route('commercial.dashboard') }}" class="flex items-center gap-3">
                <span class="flex size-10 items-center justify-center rounded-xl bg-[#d99a24] font-['Fraunces'] text-xl font-bold text-[#19271e]">B</span>
                <span>
                    <strong class="block font-['Fraunces'] text-xl tracking-wide">BEAUMIEL</strong>
                    <span class="text-[10px] uppercase tracking-[0.22em] text-[#d9cba7]">Espace commercial</span>
                </span>
            </a>
            <button id="close-sidebar" type="button" class="rounded-lg p-2 text-[#d9cba7] hover:bg-white/10 lg:hidden" aria-label="Fermer le menu">
                <span class="text-xl">×</span>
            </button>
        </div>

        <nav class="flex-1 overflow-y-auto px-4 py-6 text-sm">
            @php
                $linkBase = 'flex items-center gap-3 rounded-xl px-4 py-3 font-medium transition';
                $linkActive = 'bg-[#d99a24] text-[#19271e] shadow-lg shadow-black/10';
                $linkIdle = 'text-[#e9dfc7] hover:bg-white/8 hover:text-white';
            @endphp

            <a href="{{ route('commercial.dashboard') }}" class="{{ $linkBase }} {{ request()->routeIs('commercial.dashboard') ? $linkActive : $linkIdle }}">
                <span class="text-base">⌂</span> Tableau de bord
            </a>

            <p class="mb-2 mt-7 px-4 text-[10px] font-bold uppercase tracking-[0.2em] text-[#a99d80]">Ventes</p>
            <div class="space-y-1">
                <a href="{{ route('commercial.orders.index') }}" class="{{ $linkBase }} {{ request()->routeIs('commercial.orders.index', 'commercial.orders.show') ? $linkActive : $linkIdle }}">
                    <span>▤</span> Mes commandes
                </a>
                <a href="{{ route('commercial.orders.create') }}" class="{{ $linkBase }} {{ request()->routeIs('commercial.orders.create') ? $linkActive : $linkIdle }}">
                    <span>＋</span> Nouvelle commande
                </a>
                <a href="{{ route('commercial.sales.index') }}" class="{{ $linkBase }} {{ request()->routeIs('commercial.sales.*') ? $linkActive : $linkIdle }}">
                    <span>↗</span> Mes ventes
                </a>
            </div>

            <p class="mb-2 mt-7 px-4 text-[10px] font-bold uppercase tracking-[0.2em] text-[#a99d80]">Clients</p>
            <a href="{{ route('commercial.clients.index') }}" class="{{ $linkBase }} {{ request()->routeIs('commercial.clients.*') ? $linkActive : $linkIdle }}">
                <span>♙</span> Mes clients
            </a>

            <p class="mb-2 mt-7 px-4 text-[10px] font-bold uppercase tracking-[0.2em] text-[#a99d80]">Finances</p>
            <a href="{{ route('commercial.balance.index') }}" class="{{ $linkBase }} {{ request()->routeIs('commercial.balance.*') ? $linkActive : $linkIdle }}">
                <span>◈</span> Ma balance
            </a>

            <p class="mb-2 mt-7 px-4 text-[10px] font-bold uppercase tracking-[0.2em] text-[#a99d80]">Compte</p>
            <a href="{{ route('commercial.profile.show') }}" class="{{ $linkBase }} {{ request()->routeIs('commercial.profile.*') ? $linkActive : $linkIdle }}">
                <span>○</span> Mon profil
            </a>
        </nav>

        <div class="border-t border-white/10 p-4">
            <div class="mb-3 flex items-center gap-3 rounded-xl bg-white/5 p-3">
                <span class="flex size-10 shrink-0 items-center justify-center rounded-full bg-[#f3dfae] text-xs font-bold text-[#59400d]">{{ $initials }}</span>
                <div class="min-w-0">
                    <p class="truncate font-semibold">{{ $user->name }}</p>
                    <p class="text-xs text-[#b9ad91]">Commercial</p>
                </div>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn-logout">
                    <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 12H3m12 0-3-3m3 3-3 3m6-9h1a2 2 0 0 1 2 2v10a2 2 0 0 1-2 2h-1"/>
                    </svg>
                    Se déconnecter
                </button>
            </form>
        </div>
    </aside>

    <div class="min-h-screen lg:pl-72">
        <header class="sticky top-0 z-20 flex h-20 items-center justify-between border-b border-[#ded7c6] bg-[#fbf8f0]/95 px-4 backdrop-blur md:px-8">
            <div class="flex min-w-0 items-center gap-3">
                <button id="open-sidebar" type="button" class="rounded-xl border border-[#ded7c6] bg-white p-2.5 text-[#27382c] shadow-sm lg:hidden" aria-label="Ouvrir le menu">
                    <span class="text-lg">☰</span>
                </button>
                <div class="min-w-0">
                    <p class="text-xs font-semibold uppercase tracking-[0.16em] text-[#a06d14]">@yield('eyebrow', 'Espace commercial')</p>
                    <h1 class="truncate font-['Fraunces'] text-xl font-bold text-[#1f3025] md:text-2xl">@yield('page-title')</h1>
                </div>
            </div>
            <div class="flex items-center gap-3">
                <button type="button" disabled class="hidden rounded-xl border border-[#ded7c6] bg-white p-2.5 text-stone-400 md:block" title="Notifications à venir" aria-label="Notifications à venir">♢</button>
                <a href="{{ route('commercial.profile.show') }}" class="flex items-center gap-3 rounded-xl p-1.5 transition hover:bg-[#eee8d9]">
                    <span class="flex size-10 items-center justify-center rounded-full bg-[#d99a24] text-xs font-bold text-[#263126]">{{ $initials }}</span>
                    <span class="hidden text-left md:block">
                        <strong class="block max-w-40 truncate text-sm">{{ $user->name }}</strong>
                        <span class="text-xs text-stone-500">Compte commercial</span>
                    </span>
                </a>
            </div>
        </header>

        <main class="px-4 py-6 md:px-8 md:py-8">
            @if (session('success'))
                <div class="mb-6 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800" role="status">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="mb-6 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800" role="alert">
                    <p class="font-semibold">Veuillez corriger les informations indiquées.</p>
                    <ul class="mt-1 list-inside list-disc">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </main>
    </div>

    <script>
        (() => {
            const sidebar = document.getElementById('commercial-sidebar');
            const overlay = document.getElementById('mobile-overlay');
            const openButton = document.getElementById('open-sidebar');
            const closeButton = document.getElementById('close-sidebar');

            const open = () => {
                sidebar.classList.remove('-translate-x-full');
                overlay.classList.remove('hidden');
                document.body.classList.add('overflow-hidden');
            };

            const close = () => {
                sidebar.classList.add('-translate-x-full');
                overlay.classList.add('hidden');
                document.body.classList.remove('overflow-hidden');
            };

            openButton?.addEventListener('click', open);
            closeButton?.addEventListener('click', close);
            overlay?.addEventListener('click', close);
        })();
    </script>
    @stack('scripts')
</body>
</html>
