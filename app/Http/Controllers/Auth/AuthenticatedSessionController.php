<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    public function create(): View
    {
        return view('auth.login');
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'statut' => ['required', 'in:gerant,administration,commercial'],
            'login' => ['required_without:email', 'nullable', 'string', 'max:255'],
            'email' => ['required_without:login', 'nullable', 'string', 'max:255'],
            'password' => ['required', 'string'],
        ], [], [
            'statut' => 'statut',
            'login' => 'login',
            'password' => 'mot de passe',
        ]);

        $login = (string) ($request->input('login') ?: $request->input('email'));
        $password = (string) $request->input('password');
        $throttleKey = Str::transliterate(Str::lower($login).'|'.$request->ip());

        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            throw ValidationException::withMessages([
                'login' => __('Trop de tentatives. Réessayez dans :seconds secondes.', [
                    'seconds' => RateLimiter::availableIn($throttleKey),
                ]),
            ]);
        }

        $normalized = Str::lower($login);
        $user = User::query()
            ->where(function ($query) use ($normalized) {
                $query->whereRaw('lower(email) = ?', [$normalized])
                    ->orWhereRaw('lower(name) = ?', [$normalized]);
            })
            ->first();

        if (! $user || ! Hash::check($password, $user->password)) {
            RateLimiter::hit($throttleKey, 60);

            throw ValidationException::withMessages([
                'login' => __('Les identifiants fournis sont incorrects.'),
                'email' => __('Les identifiants fournis sont incorrects.'),
            ]);
        }

        if (! $user->isActive()) {
            RateLimiter::clear($throttleKey);

            throw ValidationException::withMessages([
                'login' => __('Votre compte est suspendu. Contactez un administrateur.'),
                'email' => __('Votre compte est suspendu. Contactez un administrateur.'),
            ]);
        }

        if (! $user->matchesLoginStatut((string) $request->input('statut'))) {
            RateLimiter::hit($throttleKey, 60);

            throw ValidationException::withMessages([
                'statut' => __('Ce compte ne correspond pas au statut sélectionné.'),
            ]);
        }

        RateLimiter::clear($throttleKey);
        Auth::login($user, $request->boolean('remember'));
        $request->session()->regenerate();

        return redirect()->to($this->destinationFor($user));
    }

    public function destroy(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }

    private function destinationFor(User $user): string
    {
        return $user->isAdmin()
            ? route('admin.home')
            : route('commercial.home');
    }
}
