<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'BEAUMIEL — Miels d’origine')</title>
    <meta name="description" content="@yield('meta_description', 'Découvrez BEAUMIEL, ses miels, leurs origines et leurs formats disponibles.')">
    <meta name="theme-color" content="#203126">
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=fraunces:500,600,700|manrope:400,500,600,700|noto-kufi-arabic:400,500,600" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
@php($isHome = request()->routeIs('public.home'))
@php($navLinks = [
    ['label' => 'Accueil', 'href' => route('public.home'), 'active' => $isHome],
    ['label' => 'Nos Miels', 'href' => route('public.products.index'), 'active' => request()->routeIs('public.products.*')],
    ['label' => 'Nos Sources', 'href' => route('public.sources.index'), 'active' => request()->routeIs('public.sources.*')],
    ['label' => 'L’univers de l’abeille', 'href' => route('public.home').'#bee-world', 'active' => false],
    ['label' => 'À propos', 'href' => route('public.home').'#about', 'active' => false],
    ['label' => 'Contact', 'href' => route('public.home').'#contact', 'active' => false],
])
<body class="bg-[#faf7ee] font-sans text-[#203126] antialiased">
    <header id="public-header" class="public-header fixed inset-x-0 top-0 z-50 border-b {{ $isHome ? 'is-over-hero' : 'is-scrolled' }}" data-over-hero="{{ $isHome ? 'true' : 'false' }}">
        <nav class="public-container flex h-[4.75rem] items-center justify-between sm:h-20" aria-label="Navigation principale">
            <a href="{{ route('public.home') }}" class="public-focus group flex items-center gap-3" aria-label="BEAUMIEL — Accueil">
                <span class="hexagon grid size-10 place-items-center bg-gradient-to-br from-[#f4cd76] to-[#b8791d] font-display text-lg font-bold text-[#241a08] transition group-hover:rotate-12">B</span>
                <span class="font-display text-lg font-semibold tracking-[.12em] sm:text-xl">BEAUMIEL</span>
            </a>

            <div class="nav-rail hidden items-center text-[10px] font-bold uppercase tracking-[.13em] xl:flex">
                @foreach ($navLinks as $link)
                    @if (! $loop->first)
                        <span aria-hidden="true" class="hexagon mx-3 size-1.5 bg-current opacity-25"></span>
                    @endif
                    <a href="{{ $link['href'] }}" class="public-focus nav-link {{ $link['active'] ? 'is-active' : '' }}" @if ($link['active']) aria-current="page" @endif>{{ $link['label'] }}</a>
                @endforeach
            </div>

            <div class="flex items-center gap-2">
                <a href="{{ url('/admin/dashboard') }}" class="public-focus btn-admin" title="Espace Admin" aria-label="Espace Admin">
                    <span class="btn-admin-icon" aria-hidden="true">
                        <svg class="size-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M8 11V8a4 4 0 1 1 8 0v3m-9 0h10a1 1 0 0 1 1 1v7a1 1 0 0 1-1 1H7a1 1 0 0 1-1-1v-7a1 1 0 0 1 1-1Z"/></svg>
                    </span>
                    <span class="hidden sm:inline">Admin</span>
                </a>
                <a href="{{ route('public.cart.index') }}" class="public-focus group relative flex items-center gap-2 rounded-full border border-[#dca943]/40 bg-[#dca943]/10 px-3 py-2.5 text-xs font-bold uppercase tracking-[.08em] transition hover:-translate-y-0.5 hover:border-[#dca943] hover:bg-[#dca943]/20 hover:text-[#8e5814] sm:px-4" aria-label="Voir le panier, {{ $cartCount }} article(s)">
                    <svg aria-hidden="true" class="size-4 transition group-hover:scale-110" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7" d="M3 3h2l2.4 10.1a2 2 0 0 0 2 1.5h7.8a2 2 0 0 0 2-1.6L21 7H6m4 12a1 1 0 1 1-2 0 1 1 0 0 1 2 0Zm9 0a1 1 0 1 1-2 0 1 1 0 0 1 2 0Z"/></svg>
                    <span class="hidden sm:inline">Panier</span>
                    <span class="grid min-h-5 min-w-5 place-items-center rounded-full bg-gradient-to-br from-[#f4cd76] to-[#b8791d] px-1 text-[10px] font-bold text-[#241a08] shadow-[0_6px_14px_-6px_rgba(176,118,24,.9)]" aria-live="polite">{{ $cartCount }}</span>
                </a>
                <button id="public-menu-open" type="button" class="public-focus menu-toggle hexagon grid size-10 place-items-center bg-[#dca943]/15 transition hover:bg-[#dca943]/35 xl:hidden" aria-label="Ouvrir le menu" aria-controls="public-mobile-menu" aria-expanded="false">
                    <svg class="menu-icon-open size-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-width="1.7" d="M4 7h16M4 12h16M4 17h16"/></svg>
                    <svg class="menu-icon-close size-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-width="1.7" d="M6 6l12 12M18 6 6 18"/></svg>
                </button>
            </div>
        </nav>
        <div id="public-mobile-menu" class="relative hidden overflow-hidden border-t border-[#dca943]/25 bg-[#faf7ee] text-[#203126] shadow-2xl xl:hidden">
            <div class="honeycomb-outline pointer-events-none absolute inset-0 opacity-60"></div>
            <div class="public-container relative grid gap-1 py-5 text-xs font-bold uppercase tracking-[.1em]">
                @foreach ($navLinks as $link)
                    <a href="{{ $link['href'] }}" class="nav-mobile-link flex items-center gap-3 rounded-xl px-4 py-3.5 {{ $link['active'] ? 'is-active' : '' }}">
                        <span aria-hidden="true" class="hexagon size-2 shrink-0 bg-[#dca943]"></span>{{ $link['label'] }}
                    </a>
                @endforeach
                <a href="{{ url('/admin/dashboard') }}" class="public-focus btn-admin btn-admin-mobile" aria-label="Espace Admin">
                    <span class="btn-admin-icon" aria-hidden="true">
                        <svg class="size-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M8 11V8a4 4 0 1 1 8 0v3m-9 0h10a1 1 0 0 1 1 1v7a1 1 0 0 1-1 1H7a1 1 0 0 1-1-1v-7a1 1 0 0 1 1-1Z"/></svg>
                    </span>
                    <span>Espace Admin</span>
                </a>
            </div>
        </div>
    </header>

    <main class="{{ $isHome ? '' : 'pt-[4.75rem] sm:pt-20' }}">
        @if (session('success') && ! request()->routeIs('public.cart.index'))
            <div class="public-container relative z-20 pt-4" role="status">
                <p class="rounded-2xl border border-[#8aa17e]/35 bg-[#e4ecdf] px-5 py-3 text-sm font-semibold text-[#285435]">{{ session('success') }}</p>
            </div>
        @endif
        @yield('content')
    </main>

    <footer id="contact" class="relative overflow-hidden bg-[#14251b] text-[#f9f4e8]">
        <div class="honeycomb-dense pointer-events-none absolute inset-0 opacity-15"></div>
        <div class="gold-dust pointer-events-none absolute inset-0 opacity-20"></div>
        <div class="public-container relative grid gap-12 py-16 md:grid-cols-2 lg:grid-cols-[1.4fr_.7fr_.7fr_1fr] lg:py-24">
            <div>
                <div class="flex items-center gap-3"><span class="hexagon grid size-11 place-items-center bg-gradient-to-br from-[#f4cd76] to-[#b8791d] font-display text-xl font-bold text-[#241a08]">B</span><p class="font-display text-2xl tracking-[.12em]">BEAUMIEL</p></div>
                <div class="gold-rule mt-6 w-28"></div>
                <p class="mt-6 max-w-sm text-sm leading-7 text-[#c9c9bc]">De la fleur à la ruche, nous révélons des miels à travers leurs origines, leurs terroirs et leur caractère naturel.</p>
            </div>
            <div>
                <h2 class="text-[10px] font-bold uppercase tracking-[.22em] text-[#dca943]">Navigation</h2>
                <div class="mt-5 grid gap-3 text-sm text-[#c9c9bc]">
                    <a href="{{ route('public.home') }}" class="public-focus hover:text-white">Accueil</a>
                    <a href="{{ route('public.products.index') }}" class="public-focus hover:text-white">Nos miels</a>
                    <a href="{{ route('public.sources.index') }}" class="public-focus hover:text-white">Nos sources</a>
                    <a href="{{ route('public.cart.index') }}" class="public-focus hover:text-white">Panier</a>
                </div>
            </div>
            <div>
                <h2 class="text-[10px] font-bold uppercase tracking-[.22em] text-[#dca943]">Découvrir</h2>
                <div class="mt-5 grid gap-3 text-sm text-[#c9c9bc]">
                    <a href="{{ route('public.home') }}#bee-world" class="public-focus hover:text-white">L’univers de l’abeille</a>
                    <a href="{{ route('public.home') }}#about" class="public-focus hover:text-white">À propos</a>
                    <a href="{{ route('public.home') }}#contact" class="public-focus hover:text-white">Contact</a>
                </div>
            </div>
            <div>
                <h2 class="text-[10px] font-bold uppercase tracking-[.22em] text-[#dca943]">Contact</h2>
                <div class="mt-5 grid gap-3 text-sm text-[#c9c9bc]">
                    @if ($publicSettings->get('phone'))<a href="tel:{{ $publicSettings->get('phone') }}">{{ $publicSettings->get('phone') }}</a>@endif
                    @if ($publicSettings->get('email'))<a href="mailto:{{ $publicSettings->get('email') }}">{{ $publicSettings->get('email') }}</a>@endif
                    @if ($publicSettings->get('address'))<p>{{ $publicSettings->get('address') }}</p>@endif
                    @if ($publicSettings->get('instagram'))<a href="{{ $publicSettings->get('instagram') }}" target="_blank" rel="noopener noreferrer">Instagram ↗</a>@endif
                    @if ($publicSettings->get('facebook'))<a href="{{ $publicSettings->get('facebook') }}" target="_blank" rel="noopener noreferrer">Facebook ↗</a>@endif
                    @if ($publicSettings->get('whatsapp'))<a href="https://wa.me/{{ preg_replace('/\D+/', '', $publicSettings->get('whatsapp')) }}" target="_blank" rel="noopener noreferrer">WhatsApp ↗</a>@endif
                    @if (! $publicSettings->get('phone') && ! $publicSettings->get('email') && ! $publicSettings->get('address'))<p>Coordonnées à venir.</p>@endif
                </div>
            </div>
        </div>
        <div class="relative border-t border-white/10">
            <div class="public-container flex flex-col gap-2 py-5 text-[11px] text-[#929d94] sm:flex-row sm:justify-between">
                <p>© {{ now()->year }} BEAUMIEL. Tous droits réservés.</p>
                <p>Le goût pur de la nature.</p>
            </div>
        </div>
    </footer>

    <script>
        (() => {
            const button = document.getElementById('public-menu-open');
            const menu = document.getElementById('public-mobile-menu');
            const header = document.getElementById('public-header');
            button?.addEventListener('click', () => {
                const open = menu.classList.toggle('hidden') === false;
                button.setAttribute('aria-expanded', String(open));
            });
            menu?.querySelectorAll('a').forEach(link => link.addEventListener('click', () => {
                menu.classList.add('hidden');
                button?.setAttribute('aria-expanded', 'false');
            }));

            if (header?.dataset.overHero === 'true') {
                const updateHeader = () => header.classList.toggle('is-scrolled', window.scrollY > 48);
                updateHeader();
                window.addEventListener('scroll', updateHeader, { passive: true });
            }

            const items = document.querySelectorAll('.reveal');
            if (!('IntersectionObserver' in window)) {
                items.forEach(item => item.classList.add('is-visible'));
                return;
            }
            const observer = new IntersectionObserver(entries => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('is-visible');
                        observer.unobserve(entry.target);
                    }
                });
            }, { threshold: 0.12 });
            items.forEach(item => observer.observe(item));
        })();
    </script>
    @stack('scripts')
</body>
</html>
