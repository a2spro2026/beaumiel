<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Administration') — BEAUMIEL</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=fraunces:600,700|manrope:400,500,600,700" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="internal-space min-h-screen bg-[#f2efe8] font-['Manrope'] text-[#283129]">
    @php
        $user = auth()->user();
        $initials = collect(explode(' ', $user->name))->filter()->take(2)
            ->map(fn ($part) => mb_strtoupper(mb_substr($part, 0, 1)))->implode('');
        $base = 'flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium transition';
        $active = 'bg-[#d9a441] text-[#211b12]';
        $idle = 'text-[#ddd3c2] hover:bg-white/8 hover:text-white';
    @endphp

    <div id="admin-overlay" class="fixed inset-0 z-30 hidden bg-black/50 lg:hidden"></div>
    <aside id="admin-sidebar" class="fixed inset-y-0 left-0 z-40 flex w-72 -translate-x-full flex-col bg-[#24251f] text-white shadow-2xl transition-transform lg:translate-x-0">
        <div class="flex h-20 items-center justify-between border-b border-white/10 px-5">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3">
                <span class="flex size-10 items-center justify-center rounded-lg bg-[#d9a441] font-['Fraunces'] text-xl font-bold text-[#24251f]">B</span>
                <span><strong class="block font-['Fraunces'] text-xl">BEAUMIEL</strong><small class="text-[10px] uppercase tracking-[.2em] text-[#b9ad99]">Administration</small></span>
            </a>
            <button id="admin-close" class="p-2 text-xl text-stone-300 lg:hidden" aria-label="Fermer">×</button>
        </div>
        <nav class="flex-1 overflow-y-auto px-3 py-5">
            <a href="{{ route('admin.dashboard') }}" class="{{ $base }} {{ request()->routeIs('admin.dashboard') ? $active : $idle }}">⌂ Tableau de bord</a>

            <p class="mb-1 mt-5 px-3 text-[9px] font-bold uppercase tracking-[.2em] text-[#8f8678]">Commercial</p>
            <a href="{{ route('admin.commercials.index') }}" class="{{ $base }} {{ request()->routeIs('admin.commercials.*') ? $active : $idle }}">♙ Commerciaux</a>
            <a href="{{ route('admin.clients.index') }}" class="{{ $base }} {{ request()->routeIs('admin.clients.*') ? $active : $idle }}">♧ Clients</a>
            <a href="{{ route('admin.orders.index', ['origin' => 'commercial']) }}" class="{{ $base }} {{ request('origin') === 'commercial' ? $active : $idle }}">▤ Commandes commerciales</a>

            <p class="mb-1 mt-5 px-3 text-[9px] font-bold uppercase tracking-[.2em] text-[#8f8678]">Catalogue</p>
            <a href="{{ route('admin.products.index') }}" class="{{ $base }} {{ request()->routeIs('admin.products.*') ? $active : $idle }}">◇ Produits</a>
            <a href="{{ route('admin.sources.index') }}" class="{{ $base }} {{ request()->routeIs('admin.sources.*') ? $active : $idle }}">⌁ Sources / Origines</a>
            <a href="{{ route('admin.formats.index') }}" class="{{ $base }} {{ request()->routeIs('admin.formats.*') ? $active : $idle }}">▱ Formats</a>

            <p class="mb-1 mt-5 px-3 text-[9px] font-bold uppercase tracking-[.2em] text-[#8f8678]">Approvisionnement</p>
            <a href="{{ route('admin.suppliers.index') }}" class="{{ $base }} {{ request()->routeIs('admin.suppliers.*') ? $active : $idle }}">▣ Fournisseurs</a>
            <a href="{{ route('admin.purchases.index') }}" class="{{ $base }} {{ request()->routeIs('admin.purchases.*') ? $active : $idle }}">↓ Achats</a>

            <p class="mb-1 mt-5 px-3 text-[9px] font-bold uppercase tracking-[.2em] text-[#8f8678]">Stock</p>
            <a href="{{ route('admin.stock.index') }}" class="{{ $base }} {{ request()->routeIs('admin.stock.index') ? $active : $idle }}">▦ État du stock</a>
            <a href="{{ route('admin.stock.movements') }}" class="{{ $base }} {{ request()->routeIs('admin.stock.movements') ? $active : $idle }}">⇄ Mouvements</a>

            <p class="mb-1 mt-5 px-3 text-[9px] font-bold uppercase tracking-[.2em] text-[#8f8678]">Ventes & finances</p>
            <a href="{{ route('admin.orders.index') }}" class="{{ $base }} {{ request()->routeIs('admin.orders.*') && !request('origin') ? $active : $idle }}">▤ Commandes</a>
            <a href="{{ route('admin.payments.index') }}" class="{{ $base }} {{ request()->routeIs('admin.payments.*') ? $active : $idle }}">◈ Paiements</a>
            <a href="{{ route('admin.expenses.index') }}" class="{{ $base }} {{ request()->routeIs('admin.expenses.*') ? $active : $idle }}">− Charges</a>
            <a href="{{ route('admin.reports.index') }}" class="{{ $base }} {{ request()->routeIs('admin.reports.*') ? $active : $idle }}">↗ Rapports</a>

            <p class="mb-1 mt-5 px-3 text-[9px] font-bold uppercase tracking-[.2em] text-[#8f8678]">Configuration</p>
            <a href="{{ route('admin.settings.edit') }}" class="{{ $base }} {{ request()->routeIs('admin.settings.*') ? $active : $idle }}">⚙ Paramètres</a>
            <a href="{{ route('admin.users.index') }}" class="{{ $base }} {{ request()->routeIs('admin.users.*') ? $active : $idle }}">◎ Utilisateurs</a>
            <a href="{{ route('admin.profile.show') }}" class="{{ $base }} {{ request()->routeIs('admin.profile.*') ? $active : $idle }}">○ Mon profil</a>
        </nav>
        <div class="border-t border-white/10 p-3">
            <div class="mb-3 flex items-center gap-3 rounded-lg bg-white/5 p-3">
                <x-user-avatar :name="$user->name" size="md" />
                <div class="min-w-0"><p class="truncate text-sm font-semibold">{{ $user->name }}</p><p class="text-xs text-[#a99e8c]">Administrateur</p></div>
            </div>
            <form method="POST" action="{{ route('logout') }}">@csrf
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
        <header class="sticky top-0 z-20 flex h-20 items-center justify-between border-b border-[#ddd7ca] bg-[#faf8f2]/95 px-4 backdrop-blur md:px-7">
            <div class="flex min-w-0 items-center gap-3">
                <button id="admin-open" class="rounded-lg border border-[#ddd7ca] bg-white p-2.5 lg:hidden" aria-label="Menu">☰</button>
                <div><p class="text-[10px] font-bold uppercase tracking-[.18em] text-[#9a6816]">@yield('eyebrow', 'Administration')</p><h1 class="truncate font-['Fraunces'] text-xl font-bold md:text-2xl">@yield('page-title')</h1></div>
            </div>
            <a href="{{ route('admin.profile.show') }}" class="flex items-center gap-3 rounded-lg p-1.5 hover:bg-[#eee9dd]">
                <x-user-avatar :name="$user->name" size="md" tone="light" />
                <span class="hidden md:block"><strong class="block max-w-40 truncate text-sm">{{ $user->name }}</strong><small class="text-stone-500">Administrateur</small></span>
            </a>
        </header>
        <main class="px-4 py-6 md:px-7 md:py-7">
            @if (session('success'))<div class="mb-5 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">{{ session('success') }}</div>@endif
            @if ($errors->any())<div class="mb-5 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800"><strong>Veuillez corriger les erreurs.</strong><ul class="mt-1 list-inside list-disc">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
            @yield('content')
        </main>
    </div>
    <script>
        (() => {
            const side = document.getElementById('admin-sidebar');
            const overlay = document.getElementById('admin-overlay');
            const open = () => { side.classList.remove('-translate-x-full'); overlay.classList.remove('hidden'); };
            const close = () => { side.classList.add('-translate-x-full'); overlay.classList.add('hidden'); };
            document.getElementById('admin-open')?.addEventListener('click', open);
            document.getElementById('admin-close')?.addEventListener('click', close);
            overlay?.addEventListener('click', close);
        })();
    </script>
    @stack('scripts')
</body>
</html>
