<?php

namespace Tests\Feature;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\Request as ClientRequest;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class ApiClientTest extends TestCase
{
    public function test_counties_are_loaded_and_filtered_from_the_api_response(): void
    {
        config(['services.api.base_uri' => 'http://posta-api.test/api']);
        Http::fake([
            '*' => Http::response([
                'counties' => [
                    ['id' => 1, 'name' => 'Pest', 'badge' => 'P'],
                    ['id' => 2, 'name' => 'Baranya', 'badge' => null],
                ],
            ]),
        ]);

        $this->get('/counties?needle=bar')
            ->assertOk()
            ->assertSee('Baranya')
            ->assertDontSee('Pest');

        Http::assertSent(fn (ClientRequest $request) => $request->url() === 'http://posta-api.test/api/counties'
        );
    }

    public function test_counties_can_be_sorted_and_are_paginated_in_pages_of_ten(): void
    {
        config(['services.api.base_uri' => 'http://posta-api.test/api']);
        $counties = [];
        for ($number = 12; $number >= 1; $number--) {
            $counties[] = [
                'id' => $number,
                'name' => sprintf('Megye %02d', $number),
                'badge' => null,
            ];
        }

        Http::fake(['*' => Http::response(['counties' => $counties])]);

        $this->get('/counties?sort=asc')
            ->assertOk()
            ->assertSee('Megye 01')
            ->assertSee('Megye 10')
            ->assertDontSee('Megye 11')
            ->assertSee('1–10 / 12 megye')
            ->assertSee('page=2');

        $this->get('/counties?sort=desc&page=2')
            ->assertOk()
            ->assertSee('Megye 02')
            ->assertSee('Megye 01')
            ->assertDontSee('Megye 03');
    }

    public function test_cities_can_be_filtered_by_county_sorted_and_paginated(): void
    {
        config(['services.api.base_uri' => 'http://posta-api.test/api']);
        $cities = [];
        for ($number = 12; $number >= 1; $number--) {
            $cities[] = [
                'id' => $number,
                'name' => sprintf('Város %02d', $number),
                'zip_code' => 1000 + $number,
                'population' => 1000,
                'county_id' => 2,
            ];
        }
        $cities[] = [
            'id' => 13,
            'name' => 'Másik város',
            'zip_code' => 2000,
            'population' => 2000,
            'county_id' => 1,
        ];

        Http::fake([
            '*cities' => Http::response(['cities' => $cities]),
            '*counties' => Http::response(['counties' => [
                ['id' => 1, 'name' => 'Pest'],
                ['id' => 2, 'name' => 'Baranya'],
            ]]),
        ]);

        $this->get('/cities?county_id=2&sort=asc')
            ->assertOk()
            ->assertSee('Város 01')
            ->assertSee('Város 10')
            ->assertDontSee('Város 11')
            ->assertDontSee('Másik város')
            ->assertSee('1–10 / 12 város')
            ->assertSee('county_id=2&sort=asc&page=2');

        $this->get('/cities?county_id=2&sort=desc&page=2')
            ->assertOk()
            ->assertSee('Város 02')
            ->assertSee('Város 01')
            ->assertDontSee('Város 03')
            ->assertDontSee('Másik város');
    }

    public function test_an_unreachable_api_returns_a_clear_service_unavailable_page(): void
    {
        Http::fake(fn () => throw new ConnectionException('Connection refused'));

        $this->get('/counties')
            ->assertStatus(503)
            ->assertSee('Az API jelenleg nem érhető el');
    }

    public function test_api_login_saves_the_bearer_token_for_protected_changes(): void
    {
        config(['services.api.base_uri' => 'http://posta-api.test/api']);
        Http::fake([
            '*' => Http::response(['token' => 'client-test-token', 'user' => ['id' => 1]]),
        ]);

        $this->post('/counties', ['name' => 'Pest'])
            ->assertRedirect(route('login'));
        $this->get('/cities/create')->assertRedirect(route('login'));

        $this->post('/login', ['email' => 'admin@example.test', 'password' => 'password'])
            ->assertRedirect(route('cities.create'))
            ->assertSessionHas('api_token', 'client-test-token');
        Http::assertSent(fn (ClientRequest $request) => $request->url() === 'http://posta-api.test/api/users/login'
        );

        $this->post('/counties', ['name' => 'Pest'])
            ->assertRedirect(route('counties.index'));

        Http::assertSent(fn (ClientRequest $request) => $request->url() === 'http://posta-api.test/api/counties'
            && $request->hasHeader('Authorization', 'Bearer client-test-token')
        );
    }
}
