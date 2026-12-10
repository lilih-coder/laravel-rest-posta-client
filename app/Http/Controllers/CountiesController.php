<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Http;
use Illuminate\View\View;

class CountiesController extends Controller
{
    public function index(Request $request): View|RedirectResponse
    {
        $response = Http::api()->get('/counties');
        $needle = trim((string) $request->query('needle', ''));
        $sort = $request->query('sort') === 'desc' ? 'desc' : 'asc';

        if ($response->failed()) {
            return view('counties.index', [
                'entities' => new LengthAwarePaginator([], 0, 10, 1, [
                    'path' => $request->url(),
                    'query' => $request->query(),
                ]),
                'needle' => $needle,
                'sort' => $sort,
            ])->with('error', 'A megyék lekérése nem sikerült. Ellenőrizd, hogy az API fut-e.');
        }

        $counties = $response->json('counties', []);

        if ($needle !== '') {
            $counties = array_values(array_filter($counties, fn (array $county) => stripos((string) ($county['name'] ?? ''), $needle) !== false
            ));
        }

        $counties = collect($counties)
            ->sortBy('name', SORT_NATURAL | SORT_FLAG_CASE, $sort === 'desc')
            ->values();
        $perPage = 10;
        $total = $counties->count();
        $lastPage = max(1, (int) ceil($total / $perPage));
        $page = min(max(1, $request->integer('page', 1)), $lastPage);
        $entities = new LengthAwarePaginator(
            $counties->forPage($page, $perPage)->values(),
            $total,
            $perPage,
            $page,
            ['path' => $request->url(), 'query' => $request->query()]
        );

        return view('counties.index', [
            'entities' => $entities,
            'needle' => $needle,
            'sort' => $sort,
        ]);
    }

    public function create(): View
    {
        return view('counties.form', ['entity' => null]);
    }

    public function show(int $id): View|RedirectResponse
    {
        $response = Http::api()->get("/counties/{$id}");

        if ($response->failed() || ! $response->json('county')) {
            return redirect()->route('counties.index')
                ->with('error', 'A megye nem található.');
        }

        $citiesResponse = Http::api()->get('/cities');

        if ($citiesResponse->failed()) {
            return redirect()->route('counties.index')
                ->with('error', 'A megye városainak lekérése nem sikerült.');
        }

        $county = $response->json('county');
        $cities = array_values(array_filter(
            $citiesResponse->json('cities', []),
            fn (array $city) => (int) ($city['county_id'] ?? 0) === $id
        ));

        return view('counties.show', compact('county', 'cities'));
    }

    public function edit(int $id): View|RedirectResponse
    {
        $response = Http::api()->get("/counties/{$id}");

        if ($response->failed() || ! $response->json('county')) {
            return redirect()->route('counties.index')
                ->with('error', 'A megye nem található.');
        }

        return view('counties.form', ['entity' => $response->json('county')]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'badge' => ['nullable', 'string', 'max:255'],
        ], [
            'name.required' => 'A megye neve kötelező.',
            'name.string' => 'A megye neve szöveg legyen.',
            'name.max' => 'A megye neve legfeljebb 255 karakter lehet.',
            'badge.string' => 'A jelvény szöveg legyen.',
            'badge.max' => 'A jelvény legfeljebb 255 karakter lehet.',
        ]);

        $response = Http::api()->post('/counties', $data);

        if ($response->failed()) {
            return back()->withErrors($response->json('errors') ?: [
                'api' => $response->json('message', 'A megye létrehozása nem sikerült.'),
            ])->withInput();
        }

        return redirect()->route('counties.index')->with('success', 'A megye létrejött.');
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'badge' => ['nullable', 'string', 'max:255'],
        ], [
            'name.required' => 'A megye neve kötelező.',
            'name.string' => 'A megye neve szöveg legyen.',
            'name.max' => 'A megye neve legfeljebb 255 karakter lehet.',
            'badge.string' => 'A jelvény szöveg legyen.',
            'badge.max' => 'A jelvény legfeljebb 255 karakter lehet.',
        ]);

        $response = Http::api()->put("/counties/{$id}", $data);

        if ($response->failed()) {
            return back()->withErrors($response->json('errors') ?: [
                'api' => $response->json('message', 'A megye módosítása nem sikerült.'),
            ])->withInput();
        }

        return redirect()->route('counties.index')->with('success', 'A megye adatai frissültek.');
    }

    public function destroy(int $id): RedirectResponse
    {
        $response = Http::api()->delete("/counties/{$id}");

        if ($response->failed()) {
            return back()->with('error', $response->json('message', 'A megye törlése nem sikerült.'));
        }

        return redirect()->route('counties.index')->with('success', 'A megye törölve.');
    }
}
