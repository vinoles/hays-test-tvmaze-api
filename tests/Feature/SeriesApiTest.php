<?php

use Illuminate\Support\Facades\Http;

test('searches series through the API', function () {
    Http::fake([
        'https://api.tvmaze.com/search/shows?q=girls' => Http::response([
            ['score' => 1, 'show' => [
                'id' => 139,
                'name' => 'Girls',
                'genres' => ['Drama'],
                'rating' => ['average' => 6.7],
            ]],
        ]),
    ]);

    $response = $this->getJson('/api/series?search=girls');

    $response->assertOk()
        ->assertJsonPath('data.0.id', 139)
        ->assertJsonPath('data.0.name', 'Girls')
        ->assertJsonPath('data.0.rating', 6.7);
});

test('returns an empty data collection when no series match', function () {
    Http::fake([
        'https://api.tvmaze.com/search/shows?q=unknown' => Http::response([]),
    ]);

    $this->getJson('/api/series?search=unknown')
        ->assertOk()
        ->assertExactJson(['data' => []]);
});

test('validates the search query', function () {
    Http::fake();

    $this->getJson('/api/series?search=x')
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['search']);

    Http::assertNothingSent();
});

test('returns the detail of a series', function () {
    Http::fake([
        'https://api.tvmaze.com/shows/139' => Http::response([
            'id' => 139,
            'name' => 'Girls',
            'genres' => ['Drama'],
            'rating' => ['average' => 6.7],
        ]),
    ]);

    $this->getJson('/api/series/139')
        ->assertOk()
        ->assertJsonPath('data.id', 139)
        ->assertJsonPath('data.name', 'Girls');
});

test('returns not found when the series does not exist', function () {
    Http::fake([
        'https://api.tvmaze.com/shows/999999' => Http::response([], 404),
    ]);

    $this->getJson('/api/series/999999')
        ->assertNotFound()
        ->assertJson(['message' => 'TVMaze series 999999 was not found.']);
});

test('returns service unavailable when TVMaze fails', function () {
    Http::fake([
        'https://api.tvmaze.com/search/shows?q=girls' => Http::response([], 503),
    ]);

    $this->getJson('/api/series?search=girls')
        ->assertServiceUnavailable()
        ->assertJson(['message' => 'TVMaze search is unavailable.']);
});
