<!DOCTYPE html>
<html lang="hu">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Posta') · Posta admin</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <header class="topbar">
        <a class="brand" href="{{ route('counties.index') }}">
            <span class="brand-mark">P</span>
            <span>Posta<span class="brand-muted"> / admin</span></span>
        </a>
        <nav class="navigation" aria-label="Fő navigáció">
            <a href="{{ route('counties.index') }}" @class(['active' => request()->routeIs('counties.*')])>Megyék</a>
            <a href="{{ route('cities.index') }}" @class(['active' => request()->routeIs('cities.*')])>Városok</a>
        </nav>
        <div class="topbar-actions">
            @if (session()->has('api_token'))
                <span class="signed-in">Bejelentkezve</span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="button button-quiet button-small" type="submit">Kilépés</button>
                </form>
            @else
                <a class="button button-primary button-small" href="{{ route('login') }}">Bejelentkezés</a>
            @endif
        </div>
    </header>

    <main class="page-shell">
        @if (session('success'))
            <div class="alert alert-success" role="status">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="alert alert-error" role="alert">{{ session('error') }}</div>
        @endif
        @if ($errors->any())
            <div class="alert alert-error" role="alert">
                <strong>Az adatok mentése nem sikerült.</strong>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        @yield('content')
    </main>
</body>
</html>
