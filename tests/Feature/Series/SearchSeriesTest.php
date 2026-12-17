<?php

use Illuminate\Http\Client\Request;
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

beforeEach(function () {
    Http::fake(function (Request $request) {
        $query = strtolower((string) ($request->data()['q'] ?? ''));

        if ($query === 'provider-error') {
            return Http::response([], 503);
        }

        if ($query === 'rate-limited') {
            return Http::response([], 429);
        }

        if ($query === 'invalid-payload') {
            return Http::response('invalid');
        }

        $results = array_filter(
            tvMazeGirlsSearchFixture(),
            fn (array $result): bool => str_contains(
                strtolower((string) ($result['show']['name'] ?? '')),
                $query,
            ),
        );

        return Http::response(array_values($results));
    });
});

test('searches series through the API', function () {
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
    $this->getJson('/api/series?search=gilmore')
        ->assertOk()
        ->assertJsonCount(1, 'data')
        ->assertJsonPath('data.0.id', 525)
        ->assertJsonPath('data.0.name', 'Gilmore Girls');

    Http::assertSent(fn (Request $request): bool => $request->data()['q'] === 'gilmore');
});

test('trims the search query before calling TVMaze', function () {
    $this->getJson('/api/series?search=%20girls%20')
        ->assertOk();

    Http::assertSent(fn (Request $request): bool => $request->data()['q'] === 'girls');
});

test('returns an empty data collection when no series match', function () {
    $this->getJson('/api/series?search=unknown')
        ->assertOk()
        ->assertJsonCount(0, 'data')
        ->assertExactJson(['data' => []]);
});

test('returns the exact validation error for a query that is too short', function () {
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

test('rejects a search query longer than 100 characters', function () {
    $this->getJson('/api/series?search=' . str_repeat('a', 101))
        ->assertUnprocessable()
        ->assertJsonPath('errors.search.0', 'The search field must not be greater than 100 characters.');

    Http::assertNothingSent();
});

test('returns service unavailable when the search provider fails', function () {
    $this->getJson('/api/series?search=provider-error')
        ->assertServiceUnavailable()
        ->assertExactJson(['message' => 'TVMaze search is unavailable.']);
});

test('returns too many requests when the search provider rate limits the client', function () {
    $this->getJson('/api/series?search=rate-limited')
        ->assertStatus(429)
        ->assertExactJson(['message' => 'TVMaze rate limit exceeded.']);
});

test('returns bad gateway when the search provider returns an invalid payload', function () {
    $this->getJson('/api/series?search=invalid-payload')
        ->assertStatus(502)
        ->assertExactJson(['message' => 'TVMaze returned an invalid search response.']);
});
