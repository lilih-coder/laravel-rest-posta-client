@extends('layouts.app')

@section('title', 'Megyék')

@section('content')
    <div class="page-heading">
        <div>
            <span class="eyebrow">TÖRZSADATOK</span>
            <h1>Megyék</h1>
            <p class="muted">A posta API megyéinek áttekintése és kezelése.</p>
        </div>
        @if (session()->has('api_token'))
            <a class="button button-primary" href="{{ route('counties.create') }}">+ Új megye</a>
        @endif
    </div>

    <section class="panel">
        <form class="search-form" method="GET" action="{{ route('counties.index') }}">
            <label class="sr-only" for="needle">Megye keresése</label>
            <input id="needle" name="needle" type="search" value="{{ $needle }}" placeholder="Keress megyenév alapján">
            <label class="sr-only" for="sort">Rendezés</label>
            <select id="sort" name="sort">
                <option value="asc" @selected($sort === 'asc')>Név: A–Z</option>
                <option value="desc" @selected($sort === 'desc')>Név: Z–A</option>
            </select>
            <button class="button button-secondary" type="submit">Alkalmazás</button>
            @if ($needle !== '' || $sort !== 'asc')
                <a class="button button-quiet" href="{{ route('counties.index') }}">Törlés</a>
            @endif
        </form>

        @if ($entities->total() > 0)
            <div class="table-wrap">
                <table>
                    <thead><tr><th>Megye</th><th>Azonosító</th><th class="table-actions">Műveletek</th></tr></thead>
                    <tbody>
                    @foreach ($entities as $entity)
                        <tr>
                            <td>
                                <a class="entity-link" href="{{ route('counties.show', $entity['id']) }}">{{ $entity['name'] }}</a>
                                @if (!empty($entity['badge']))
                                    <span class="badge">{{ $entity['badge'] }}</span>
                                @endif
                            </td>
                            <td class="muted">#{{ $entity['id'] }}</td>
                            <td class="table-actions">
                                <a class="text-action" href="{{ route('counties.show', $entity['id']) }}">Részletek</a>
                                @if (session()->has('api_token'))
                                    <a class="text-action" href="{{ route('counties.edit', $entity['id']) }}">Szerkesztés</a>
                                    <form method="POST" action="{{ route('counties.destroy', $entity['id']) }}" onsubmit="return confirm('Biztosan törlöd ezt a megyét?');">
                                        @csrf
                                        @method('DELETE')
                                        <button class="text-action text-danger" type="submit">Törlés</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
            <div class="list-footer">
                <span class="muted">Megjelenítve: {{ $entities->firstItem() }}–{{ $entities->lastItem() }} / {{ $entities->total() }} megye</span>
                @include('components.pagination', ['paginator' => $entities])
            </div>
        @else
            <div class="empty-state">
                <span class="empty-icon">⌕</span>
                <h2>{{ $needle !== '' ? 'Nincs találat' : 'Még nincsenek megyék' }}</h2>
                <p class="muted">{{ $needle !== '' ? 'Próbálkozz másik keresőkifejezéssel.' : 'Az API még nem tartalmaz megyéket.' }}</p>
            </div>
        @endif
    </section>
@endsection
