<?php

use App\Exceptions\TvMazeInvalidResponseException;
use App\Exceptions\TvMazeNotFoundException;
use App\Exceptions\TvMazeRateLimitedException;
use App\Exceptions\TvMazeUnavailableException;
use App\Services\TvMazeService;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;

test('normalizes the search response from TVMaze', function () {
    Http::fake([
        'https://api.tvmaze.com/search/shows?q=girls' => Http::response([
            ['score' => 1, 'show' => [
                'id' => 139,
                'name' => 'Girls',
                'genres' => ['Drama'],
                'rating' => ['average' => 6.7],
                'image' => ['medium' => 'medium.jpg'],
            ]],
        ]),
    ]);

    $result = app(TvMazeService::class)->search('girls');

    expect($result)->toHaveCount(1)
        ->and($result[0])->toMatchArray([
            'id' => 139,
            'name' => 'Girls',
            'genres' => ['Drama'],
            'rating' => 6.7,
        ]);
});

test('normalizes the detail response from TVMaze', function () {
    Http::fake([
        'https://api.tvmaze.com/shows/139' => Http::response([
            'id' => 139,
            'name' => 'Girls',
            'averageRuntime' => 30,
            'officialSite' => 'https://example.com',
            'rating' => ['average' => 6.7],
        ]),
    ]);

    $result = app(TvMazeService::class)->find(139);

    expect($result)->toMatchArray([
        'id' => 139,
        'name' => 'Girls',
        'average_runtime' => 30,
        'official_site' => 'https://example.com',
        'rating' => 6.7,
    ]);
});

test('returns an empty array when TVMaze has no search results', function () {
    Http::fake([
        'https://api.tvmaze.com/search/shows?q=unknown' => Http::response([]),
    ]);

    expect(app(TvMazeService::class)->search('unknown'))->toBe([]);
});

test('ignores malformed search results', function () {
    Http::fake([
        'https://api.tvmaze.com/search/shows?q=girls' => Http::response([
            ['unexpected' => true],
            ['show' => 'invalid'],
            ['show' => ['id' => 139, 'name' => 'Girls']],
        ]),
    ]);

    $result = app(TvMazeService::class)->search('girls');

    expect($result)
        ->toHaveCount(1)
        ->and($result[0]['name'] ?? null)
        ->toBe('Girls');
});

test('throws when TVMaze returns an invalid response', function () {
    Http::fake([
        'https://api.tvmaze.com/shows/139' => Http::response(['unexpected' => true]),
    ]);

    expect(fn () => app(TvMazeService::class)->find(139))
        ->toThrow(TvMazeInvalidResponseException::class);
});

test('throws when TVMaze cannot find a series', function () {
    Http::fake([
        'https://api.tvmaze.com/shows/999999' => Http::response([], 404),
    ]);

    expect(fn () => app(TvMazeService::class)->find(999999))
        ->toThrow(TvMazeNotFoundException::class);
});

test('throws when TVMaze rate limits a request', function () {
    Http::fake([
        'https://api.tvmaze.com/search/shows?q=girls' => Http::response([], 429),
    ]);

    expect(fn () => app(TvMazeService::class)->search('girls'))
        ->toThrow(TvMazeRateLimitedException::class);
});

test('throws when TVMaze rate limits a detail request', function () {
    Http::fake([
        'https://api.tvmaze.com/shows/139' => Http::response([], 429),
    ]);

    expect(fn () => app(TvMazeService::class)->find(139))
        ->toThrow(TvMazeRateLimitedException::class);
});

test('throws when TVMaze cannot be reached', function () {
    Http::fake(function () {
        throw new ConnectionException('Connection failed.');
    });

    expect(fn () => app(TvMazeService::class)->search('girls'))
        ->toThrow(TvMazeUnavailableException::class);
});
