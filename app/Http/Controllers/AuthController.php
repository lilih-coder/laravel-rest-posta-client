<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLoginForm(): View
    {
        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ], [
            'email.required' => 'Az e-mail-cím megadása kötelező.',
            'email.email' => 'Adj meg egy érvényes e-mail-címet.',
            'password.required' => 'A jelszó megadása kötelező.',
        ]);

        $response = Http::api()->post('/users/login', $credentials);

        if ($response->failed() || ! $response->json('token')) {
            return back()
                ->withErrors(['email' => 'A bejelentkezés nem sikerült. Ellenőrizd az adatokat és az API elérhetőségét.'])
                ->onlyInput('email');
        }

        $request->session()->regenerate();
        $request->session()->put('api_token', $response->json('token'));

        return redirect()->intended(route('counties.index'))
            ->with('success', 'Sikeresen bejelentkeztél.');
    }

    public function logout(Request $request): RedirectResponse
    {
        $request->session()->forget('api_token');
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Kijelentkeztél.');
    }
}
