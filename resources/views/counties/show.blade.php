@extends('layouts.app')

@section('title', $county['name'])

@section('content')
    <div class="page-heading">
        <div>
            <a class="back-link" href="{{ route('counties.index') }}">← Vissza a megyékhez</a>
            <span class="eyebrow">MEGYE · #{{ $county['id'] }}</span>
            <h1>{{ $county['name'] }}</h1>
            @if (!empty($county['badge']))
                <span class="badge">{{ $county['badge'] }}</span>
            @endif
        </div>
        @if (session()->has('api_token'))
            <a class="button button-secondary" href="{{ route('counties.edit', $county['id']) }}">Megye szerkesztése</a>
        @endif
    </div>

    <section class="panel">
        <div class="section-heading">
            <div>
                <h2>A megyéhez tartozó városok</h2>
                <p class="muted">{{ count($cities) }} város</p>
            </div>
            @if (session()->has('api_token'))
                <a class="text-action" href="{{ route('cities.create') }}">+ Város hozzáadása</a>
            @endif
        </div>
        @if (count($cities))
            <div class="city-grid">
                @foreach ($cities as $city)
                    <a class="city-card" href="{{ route('cities.show', $city['id']) }}">
                        <span class="zip-chip">{{ $city['zip_code'] }}</span>
                        <strong>{{ $city['name'] }}</strong>
                        <span class="muted">{{ number_format((int) $city['population'], 0, ',', ' ') }} fő</span>
                    </a>
                @endforeach
            </div>
        @else
            <div class="empty-state compact">
                <p class="muted">Ehhez a megyéhez még nincs város rögzítve.</p>
            </div>
        @endif
    </section>
@endsection
