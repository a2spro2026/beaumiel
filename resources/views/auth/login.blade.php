<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Connexion interne — BEAUMIEL</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body { margin: 0; min-height: 100vh; background: #f4ead6; color: #3a2418; font-family: Georgia, serif; }
        .login-wrap { min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 24px; }
        .login-card { width: 100%; max-width: 440px; background: #fffdf8; border: 1px solid #e2c98a; border-radius: 24px; padding: 32px 28px 28px; box-shadow: 0 24px 50px -28px rgba(74, 44, 20, .45); }
        .login-logo { display: block; width: min(100%, 280px); height: auto; margin: 0 auto 18px; }
        .login-card h1 { margin: 0; text-align: center; font-size: 1.65rem; }
        .login-card p.lead { margin: 8px 0 22px; text-align: center; color: #7a6554; font-size: .92rem; font-family: sans-serif; }
        .login-card label { display: block; margin-bottom: 6px; font-size: .86rem; font-weight: 700; font-family: sans-serif; }
        .login-card input, .login-card select { width: 100%; box-sizing: border-box; border: 1px solid #d9c7a8; background: #fffaf1; border-radius: 12px; padding: 12px 14px; font-size: .95rem; font-family: sans-serif; }
        .login-card .field { margin-bottom: 16px; }
        .login-card button { width: 100%; margin-top: 8px; border: 0; border-radius: 999px; padding: 14px 18px; background: linear-gradient(135deg, #e4ad41, #b8791d); color: #241a08; font-weight: 700; letter-spacing: .12em; text-transform: uppercase; cursor: pointer; font-family: sans-serif; }
        .login-card .back { display: block; margin-top: 22px; text-align: center; color: #8e5814; font-family: sans-serif; font-size: .9rem; text-decoration: none; }
        .login-card .error { margin: 6px 0 0; color: #9b2c2c; font-size: .85rem; font-family: sans-serif; }
        .remember { display: flex; align-items: center; gap: 8px; font-family: sans-serif; font-size: .9rem; color: #6a5340; }
        .remember input { width: auto; }
    </style>
</head>
<body>
    <main class="login-wrap">
        <section class="login-card">
            <img src="{{ asset('images/beaumiel-logo.png') }}" alt="BEAUMIEL — Miel, fruits secs, dattes" class="login-logo" width="280" height="280">
            <h1>Connexion interne</h1>
            <p class="lead">Sélectionnez votre statut, puis saisissez vos identifiants.</p>

            <form method="POST" action="{{ route('login.store') }}">
                @csrf

                <div class="field">
                    <label for="statut">Statut</label>
                    <select id="statut" name="statut" required>
                        <option value="">Choisir un statut</option>
                        <option value="gerant" @selected(old('statut', 'gerant') === 'gerant')>Gérant</option>
                        <option value="administration" @selected(old('statut') === 'administration')>Administration</option>
                        <option value="commercial" @selected(old('statut') === 'commercial')>Commercial</option>
                    </select>
                    @error('statut')<p class="error" role="alert">{{ $message }}</p>@enderror
                </div>

                <div class="field">
                    <label for="login">Login</label>
                    <input id="login" name="login" type="text" value="{{ old('login', 'zerraguiabdelilah') }}" required autocomplete="username">
                    @error('login')<p class="error" role="alert">{{ $message }}</p>@enderror
                    @error('email')
                        @if ($message !== ($errors->first('login')))
                            <p class="error" role="alert">{{ $message }}</p>
                        @endif
                    @enderror
                </div>

                <div class="field">
                    <label for="password">Mot de passe</label>
                    <input id="password" name="password" type="password" value="{{ old('password', '0661755048') }}" required autocomplete="current-password">
                    @error('password')<p class="error" role="alert">{{ $message }}</p>@enderror
                </div>

                <label class="remember">
                    <input type="checkbox" name="remember" value="1">
                    Se souvenir de moi
                </label>

                <button type="submit">Se connecter</button>
            </form>

            <a class="back" href="{{ route('public.home') }}">← Retour au site</a>
        </section>
    </main>
</body>
</html>
