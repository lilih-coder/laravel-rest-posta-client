@extends('layouts.app')

@section('title', $city['name'])

@section('content')
    <div class="page-heading">
        <div>
            <a class="back-link" href="{{ route('cities.index') }}">← Vissza a városokhoz</a>
            <span class="eyebrow">VÁROS · #{{ $city['id'] }}</span>
            <h1>{{ $city['name'] }}</h1>
        </div>
        @if (session()->has('api_token'))
            <a class="button button-secondary" href="{{ route('cities.edit', $city['id']) }}">Város szerkesztése</a>
        @endif
    </div>
    <section class="panel details-grid">
        <div><span class="detail-label">Irányítószám</span><strong class="zip-chip">{{ str_pad((string) $city['zip_code'], 4, '0', STR_PAD_LEFT) }}</strong></div>
        <div><span class="detail-label">Megye</span><strong>{{ $county['name'] ?? '—' }}</strong></div>
        <div><span class="detail-label">Lakosság</span><strong>{{ number_format((int) $city['population'], 0, ',', ' ') }} fő</strong></div>
    </section>
@endsection
