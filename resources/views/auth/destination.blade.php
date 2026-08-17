<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title }} — BEAUMIEL</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#f7f1e3] text-[#241b0f]">
    <main class="flex min-h-screen items-center justify-center px-6 py-12">
        <section class="w-full max-w-xl rounded-2xl border border-amber-900/10 bg-white p-8 shadow-xl shadow-amber-950/5">
            <p class="text-xs font-semibold tracking-[0.3em] text-amber-700">BEAUMIEL</p>
            <h1 class="mt-3 text-3xl font-semibold">{{ $title }}</h1>
            <p class="mt-3 text-stone-600">{{ $description }}</p>

            <div class="mt-8 rounded-xl bg-amber-50 p-4 text-sm">
                <p><span class="font-semibold">Utilisateur :</span> {{ auth()->user()->name }}</p>
                <p class="mt-1"><span class="font-semibold">Rôle :</span> {{ auth()->user()->role }}</p>
            </div>

            <form method="POST" action="{{ route('logout') }}" class="mt-8">
                @csrf
                <button
                    type="submit"
                    class="rounded-lg bg-stone-900 px-5 py-3 text-sm font-semibold text-white transition hover:bg-stone-700"
                >
                    Se déconnecter
                </button>
            </form>
        </section>
    </main>
</body>
</html>
