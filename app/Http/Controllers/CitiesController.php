<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Http;
use Illuminate\View\View;

class CitiesController extends Controller
{
    public function index(Request $request): View|RedirectResponse
    {
        $citiesResponse = Http::api()->get('/cities');
        $countiesResponse = Http::api()->get('/counties');
        $sort = $request->query('sort') === 'desc' ? 'desc' : 'asc';
        $selectedCountyId = (string) $request->query('county_id', '');

        if ($citiesResponse->failed() || $countiesResponse->failed()) {
            return view('cities.index', [
                'entities' => new LengthAwarePaginator([], 0, 10, 1, [
                    'path' => $request->url(),
                    'query' => $request->query(),
                ]),
                'countyNames' => [],
                'counties' => [],
                'selectedCountyId' => $selectedCountyId,
                'sort' => $sort,
            ])->with('error', 'A városok vagy a megyék lekérése nem sikerült. Ellenőrizd, hogy az API fut-e.');
        }

        $counties = $countiesResponse->json('counties', []);
        $countyNames = [];
        foreach ($counties as $county) {
            $countyNames[$county['id']] = $county['name'];
        }

        $cities = collect($citiesResponse->json('cities', []));

        if ($selectedCountyId !== '') {
            $cities = $cities->filter(fn (array $city) => (string) ($city['county_id'] ?? '') === $selectedCountyId);
        }

        $cities = $cities->sortBy('name', SORT_NATURAL | SORT_FLAG_CASE, $sort === 'desc')->values();
        $perPage = 10;
        $total = $cities->count();
        $lastPage = max(1, (int) ceil($total / $perPage));
        $page = min(max(1, $request->integer('page', 1)), $lastPage);
        $entities = new LengthAwarePaginator(
            $cities->forPage($page, $perPage)->values(),
            $total,
            $perPage,
            $page,
            ['path' => $request->url(), 'query' => $request->query()]
        );

        return view('cities.index', [
            'entities' => $entities,
            'countyNames' => $countyNames,
            'counties' => $counties,
            'selectedCountyId' => $selectedCountyId,
            'sort' => $sort,
        ]);
    }

    public function create(): View|RedirectResponse
    {
        $counties = $this->fetchCounties();

        if ($counties instanceof RedirectResponse) {
            return $counties;
        }

        return view('cities.form', ['entity' => null, 'counties' => $counties]);
    }

    public function show(int $id): View|RedirectResponse
    {
        $response = Http::api()->get("/cities/{$id}");

        if ($response->failed() || ! $response->json('city')) {
            return redirect()->route('cities.index')->with('error', 'A város nem található.');
        }

        $counties = $this->fetchCounties();
        if ($counties instanceof RedirectResponse) {
            return $counties;
        }

        $city = $response->json('city');
        $county = collect($counties)->firstWhere('id', $city['county_id'] ?? null);

        return view('cities.show', compact('city', 'county'));
    }

    public function edit(int $id): View|RedirectResponse
    {
        $response = Http::api()->get("/cities/{$id}");

        if ($response->failed() || ! $response->json('city')) {
            return redirect()->route('cities.index')->with('error', 'A város nem található.');
        }

        $counties = $this->fetchCounties();
        if ($counties instanceof RedirectResponse) {
            return $counties;
        }

        return view('cities.form', ['entity' => $response->json('city'), 'counties' => $counties]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validatedCity($request);
        $response = Http::api()->post('/cities', $data);

        if ($response->failed()) {
            return back()->withErrors($response->json('errors') ?: [
                'api' => $response->json('message', 'A város létrehozása nem sikerült.'),
            ])->withInput();
        }

        return redirect()->route('cities.index')->with('success', 'A város létrejött.');
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $data = $this->validatedCity($request);
        $response = Http::api()->put("/cities/{$id}", $data);

        if ($response->failed()) {
            return back()->withErrors($response->json('errors') ?: [
                'api' => $response->json('message', 'A város módosítása nem sikerült.'),
            ])->withInput();
        }

        return redirect()->route('cities.index')->with('success', 'A város adatai frissültek.');
    }

    public function destroy(int $id): RedirectResponse
    {
        $response = Http::api()->delete("/cities/{$id}");

        if ($response->failed()) {
            return back()->with('error', $response->json('message', 'A város törlése nem sikerült.'));
        }

        return redirect()->route('cities.index')->with('success', 'A város törölve.');
    }

    private function validatedCity(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'zip_code' => ['required', 'integer', 'between:1000,9999'],
            'population' => ['required', 'integer', 'min:1'],
            'county_id' => ['required', 'integer'],
        ], [
            'name.required' => 'A város neve kötelező.',
            'name.string' => 'A város neve szöveg legyen.',
            'name.max' => 'A város neve legfeljebb 255 karakter lehet.',
            'zip_code.required' => 'Az irányítószám megadása kötelező.',
            'zip_code.integer' => 'Az irányítószám egész szám legyen.',
            'zip_code.between' => 'Az irányítószám 1000 és 9999 közötti érték legyen.',
            'population.required' => 'A lakosságszám megadása kötelező.',
            'population.integer' => 'A lakosságszám egész szám legyen.',
            'population.min' => 'A lakosságszám legalább 1 legyen.',
            'county_id.required' => 'Válassz megyét.',
            'county_id.integer' => 'A kiválasztott megye érvénytelen.',
        ]);
    }

    private function fetchCounties(): array|RedirectResponse
    {
        $response = Http::api()->get('/counties');

        if ($response->failed()) {
            return redirect()->route('cities.index')
                ->with('error', 'A megyék lekérése nem sikerült. Ellenőrizd, hogy az API fut-e.');
        }

        return $response->json('counties', []);
    }
}
