@extends('layouts.app')

@section('title', $entity ? 'Város szerkesztése' : 'Új város')

@section('content')
    <div class="page-heading">
        <div>
            <a class="back-link" href="{{ route('cities.index') }}">← Vissza a városokhoz</a>
            <h1>{{ $entity ? 'Város szerkesztése' : 'Új város' }}</h1>
            <p class="muted">Add meg a település adatait.</p>
        </div>
    </div>
    <section class="panel form-panel">
        <form method="POST" action="{{ $entity ? route('cities.update', $entity['id']) : route('cities.store') }}" class="stack-form">
            @csrf
            @if ($entity)
                @method('PUT')
            @endif
            <label for="name">Város neve <span class="required">*</span></label>
            <input id="name" name="name" type="text" value="{{ old('name', $entity['name'] ?? '') }}" maxlength="255" required autofocus>
            <div class="form-row">
                <div>
                    <label for="zip_code">Irányítószám <span class="required">*</span></label>
                    <input id="zip_code" name="zip_code" type="number" value="{{ old('zip_code', $entity['zip_code'] ?? '') }}" min="1000" max="9999" step="1" required>
                </div>
                <div>
                    <label for="population">Lakosság <span class="required">*</span></label>
                    <input id="population" name="population" type="number" value="{{ old('population', $entity['population'] ?? '') }}" min="1" step="1" required>
                </div>
            </div>
            <label for="county_id">Megye <span class="required">*</span></label>
            <select id="county_id" name="county_id" required>
                <option value="">Válassz megyét</option>
                @foreach ($counties as $county)
                    <option value="{{ $county['id'] }}" @selected((string) old('county_id', $entity['county_id'] ?? '') === (string) $county['id'])>{{ $county['name'] }}</option>
                @endforeach
            </select>
            <div class="form-actions">
                <a class="button button-quiet" href="{{ route('cities.index') }}">Mégse</a>
                <button class="button button-primary" type="submit">Mentés</button>
            </div>
        </form>
    </section>
@endsection
