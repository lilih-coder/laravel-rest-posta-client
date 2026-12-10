@extends('layouts.app')

@section('title', 'Városok')

@section('content')
    <div class="page-heading">
        <div>
            <span class="eyebrow">TÖRZSADATOK</span>
            <h1>Városok</h1>
            <p class="muted">A települések és irányítószámok kezelése.</p>
        </div>
        @if (session()->has('api_token'))
            <a class="button button-primary" href="{{ route('cities.create') }}">+ Új város</a>
        @endif
    </div>

    <section class="panel">
        <form class="search-form" method="GET" action="{{ route('cities.index') }}">
            <label for="county_id">Megye</label>
            <select id="county_id" name="county_id">
                <option value="">Minden megye</option>
                @foreach ($counties as $county)
                    <option value="{{ $county['id'] }}" @selected($selectedCountyId === (string) $county['id'])>{{ $county['name'] }}</option>
                @endforeach
            </select>
            <label class="sr-only" for="sort">Rendezés</label>
            <select id="sort" name="sort">
                <option value="asc" @selected($sort === 'asc')>Név: A–Z</option>
                <option value="desc" @selected($sort === 'desc')>Név: Z–A</option>
            </select>
            <button class="button button-secondary" type="submit">Alkalmazás</button>
            @if ($selectedCountyId !== '' || $sort !== 'asc')
                <a class="button button-quiet" href="{{ route('cities.index') }}">Törlés</a>
            @endif
        </form>

        @if ($entities->total() > 0)
            <div class="table-wrap">
                <table>
                    <thead><tr><th>Város</th><th>Irányítószám</th><th>Megye</th><th>Lakosság</th><th class="table-actions">Műveletek</th></tr></thead>
                    <tbody>
                    @foreach ($entities as $entity)
                        <tr>
                            <td><a class="entity-link" href="{{ route('cities.show', $entity['id']) }}">{{ $entity['name'] }}</a></td>
                            <td><span class="zip-chip">{{ str_pad((string) $entity['zip_code'], 4, '0', STR_PAD_LEFT) }}</span></td>
                            <td>{{ $countyNames[$entity['county_id']] ?? '—' }}</td>
                            <td>{{ number_format((int) $entity['population'], 0, ',', ' ') }} fő</td>
                            <td class="table-actions">
                                <a class="text-action" href="{{ route('cities.show', $entity['id']) }}">Részletek</a>
                                @if (session()->has('api_token'))
                                    <a class="text-action" href="{{ route('cities.edit', $entity['id']) }}">Szerkesztés</a>
                                    <form method="POST" action="{{ route('cities.destroy', $entity['id']) }}" onsubmit="return confirm('Biztosan törlöd ezt a várost?');">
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
                <span class="muted">Megjelenítve: {{ $entities->firstItem() }}–{{ $entities->lastItem() }} / {{ $entities->total() }} város</span>
                @include('components.pagination', ['paginator' => $entities])
            </div>
        @else
            <div class="empty-state">
                <span class="empty-icon">⌕</span>
                <h2>{{ $selectedCountyId !== '' ? 'Nincs találat' : 'Még nincsenek városok' }}</h2>
                <p class="muted">{{ $selectedCountyId !== '' ? 'A kiválasztott megyéhez nem tartozik város.' : 'Az API még nem tartalmaz városokat.' }}</p>
            </div>
        @endif
    </section>
@endsection
