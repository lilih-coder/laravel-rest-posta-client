@extends('layouts.app')

@section('title', $entity ? 'Megye szerkesztése' : 'Új megye')

@section('content')
    <div class="page-heading">
        <div>
            <a class="back-link" href="{{ route('counties.index') }}">← Vissza a megyékhez</a>
            <h1>{{ $entity ? 'Megye szerkesztése' : 'Új megye' }}</h1>
            <p class="muted">Az adatok közvetlenül a távoli API-ba kerülnek mentésre.</p>
        </div>
    </div>
    <section class="panel form-panel">
        <form method="POST" action="{{ $entity ? route('counties.update', $entity['id']) : route('counties.store') }}" class="stack-form">
            @csrf
            @if ($entity)
                @method('PUT')
            @endif
            <label for="name">Megye neve <span class="required">*</span></label>
            <input id="name" name="name" type="text" value="{{ old('name', $entity['name'] ?? '') }}" maxlength="255" required autofocus>
            <label for="badge">Jelvény</label>
            <input id="badge" name="badge" type="text" value="{{ old('badge', $entity['badge'] ?? '') }}" maxlength="255">
            <div class="form-actions">
                <a class="button button-quiet" href="{{ route('counties.index') }}">Mégse</a>
                <button class="button button-primary" type="submit">Mentés</button>
            </div>
        </form>
    </section>
@endsection
