<?php

use Illuminate\Support\Facades\Http;

function tvMazeGirlsSearchFixture(): array
{
    return json_decode(
        file_get_contents(base_path('tests/Fixtures/tvmaze-search-girls.json')),
        true,
        512,
        JSON_THROW_ON_ERROR,
    );
}

test('searches series through the API', function () {
    Http::fake([
        'https://api.tvmaze.com/search/shows?q=girls' => Http::response([
            ...tvMazeGirlsSearchFixture(),
        ]),
    ]);

    $response = $this->getJson('/api/series?search=girls');

    $response->assertOk()
        ->assertJsonCount(10, 'data')
        ->assertJsonPath('data.0.id', 139)
        ->assertJsonPath('data.0.name', 'Girls')
        ->assertJsonPath('data.0.genres', ['Drama', 'Romance'])
        ->assertJsonPath('data.0.rating', 6.4)
        ->assertJsonPath('data.0.image.medium', 'https://static.tvmaze.com/uploads/images/medium_portrait/31/78286.jpg')
        ->assertJsonPath('data.2.name', 'Gilmore Girls');
});

test('returns exactly one result when TVMaze returns one match', function () {
    Http::fake([
        'https://api.tvmaze.com/search/shows?q=unique' => Http::response([
            tvMazeGirlsSearchFixture()[0],
        ]),
    ]);

    $this->getJson('/api/series?search=unique')
        ->assertOk()
        ->assertJsonCount(1, 'data')
        ->assertJsonPath('data.0.id', 139);
});

test('returns an empty data collection when no series match', function () {
    Http::fake([
        'https://api.tvmaze.com/search/shows?q=unknown' => Http::response([]),
    ]);

    $this->getJson('/api/series?search=unknown')
        ->assertOk()
        ->assertExactJson(['data' => []]);
});

test('returns the exact validation error for a query that is too short', function () {
    Http::fake();

    $this->getJson('/api/series?search=x')
        ->assertUnprocessable()
        ->assertExactJson([
            'message' => 'The search field must be at least 2 characters.',
            'errors' => [
                'search' => ['The search field must be at least 2 characters.'],
            ],
        ]);

    Http::assertNothingSent();
});

test('returns the exact validation error when the query is missing', function () {
    Http::fake();

    $this->getJson('/api/series')
        ->assertUnprocessable()
        ->assertExactJson([
            'message' => 'The search field is required.',
            'errors' => [
                'search' => ['The search field is required.'],
            ],
        ]);

    Http::assertNothingSent();
});

test('returns service unavailable when the search provider fails', function () {
    Http::fake([
        'https://api.tvmaze.com/search/shows?q=girls' => Http::response([], 503),
    ]);

    $this->getJson('/api/series?search=girls')
        ->assertServiceUnavailable()
        ->assertExactJson(['message' => 'TVMaze search is unavailable.']);
});

test('returns bad gateway when the search provider returns an invalid payload', function () {
    Http::fake([
        'https://api.tvmaze.com/search/shows?q=girls' => Http::response('invalid'),
    ]);

    $this->getJson('/api/series?search=girls')
        ->assertStatus(502)
        ->assertExactJson(['message' => 'TVMaze returned an invalid search response.']);
});
