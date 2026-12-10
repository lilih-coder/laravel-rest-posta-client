@extends('layouts.app')

@section('title', 'Az API nem érhető el')

@section('content')
    <section class="panel empty-state">
        <span class="empty-icon">!</span>
        <h1>Az API jelenleg nem érhető el</h1>
        <p class="muted">Ellenőrizd, hogy fut-e a Laravel-Rest-Posta-4 szerver, és helyes-e az <code>API_URL</code> beállítás.</p>
        <a class="button button-primary" href="{{ route('counties.index') }}" style="margin-top: 20px">Újrapróbálás</a>
    </section>
@endsection
