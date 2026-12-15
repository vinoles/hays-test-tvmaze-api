<?php

use Illuminate\Support\Facades\Http;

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
        ->assertJsonPath('data.name', 'Girls')
        ->assertJsonPath('data.genres', ['Drama'])
        ->assertJsonPath('data.rating', 6.7);
});

test('returns not found when the series does not exist', function () {
    Http::fake([
        'https://api.tvmaze.com/shows/999999' => Http::response([], 404),
    ]);

    $this->getJson('/api/series/999999')
        ->assertNotFound()
        ->assertExactJson(['message' => 'TVMaze series 999999 was not found.']);
});

test('returns not found when the series id is not numeric', function () {
    Http::fake();

    $this->getJson('/api/series/not-a-number')
        ->assertNotFound();

    Http::assertNothingSent();
});
