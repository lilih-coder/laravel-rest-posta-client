@extends('layouts.app')

@section('title', 'Bejelentkezés')

@section('content')
    <section class="auth-wrap">
        <div class="auth-card">
            <span class="eyebrow">POSTA · ADMINISZTRÁCIÓ</span>
            <h1>Bejelentkezés</h1>
            <p class="muted">A városok és megyék módosításához jelentkezz be az API felhasználói fiókoddal.</p>
            <form method="POST" action="{{ route('login.store') }}" class="stack-form">
                @csrf
                <label for="email">E-mail-cím</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="username" required autofocus>
                <label for="password">Jelszó</label>
                <input id="password" name="password" type="password" autocomplete="current-password" required>
                <button class="button button-primary button-wide" type="submit">Belépés</button>
            </form>
            <p class="form-hint">Az API címe: <code>{{ config('services.api.base_uri') }}</code></p>
        </div>
    </section>
@endsection
