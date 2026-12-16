<?php

namespace App\Http\Controllers;

use App\Enums\Role;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AuthController extends Controller
{
    /**
     * E-pošta iz obrazca, brez velikih črk in presledkov; seznam ali drugo
     * nebesedilo postane prazen niz, da se zahteva ne konča s 500.
     */
    private static function email(Request $request): string
    {
        $value = $request->input('email');

        return is_string($value) ? Str::lower(trim($value)) : '';
    }

    public function showLogin(): View
    {
        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $request->merge(['email' => self::email($request)]);

        $data = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        // Naslov IP poda lahko napadalec (X-Forwarded-For), zato štejemo tudi po sami e-pošti.
        $emailKey = 'prijava:'.Str::lower($data['email']);
        $ipKey = $emailKey.'|'.$request->ip();

        foreach ([$emailKey => 10, $ipKey => 5] as $key => $allowed) {
            if (RateLimiter::tooManyAttempts($key, $allowed)) {
                throw ValidationException::withMessages([
                    'email' => 'Preveč poskusov. Poskusite znova čez '.RateLimiter::availableIn($key).' sekund.',
                ]);
            }
        }

        if (! Auth::attempt($data, $request->boolean('remember'))) {
            RateLimiter::hit($emailKey, 60);
            RateLimiter::hit($ipKey, 60);

            throw ValidationException::withMessages([
                'email' => 'E-pošta in geslo se ne ujemata.',
            ]);
        }

        RateLimiter::clear($emailKey);
        RateLimiter::clear($ipKey);

        $request->session()->regenerate();

        return redirect()->intended(route('garden.index'));
    }

    public function showRegister(): View
    {
        return view('auth.register');
    }

    public function register(Request $request): RedirectResponse
    {
        $request->merge(['email' => self::email($request)]);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:190', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => $data['password'],
            'role' => Role::Uporabnik,
            'email_verified_at' => now(),
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('garden.index');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }
}
