<?php

use App\Services\TvMazeService;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;

function tvMazeShowOneFixture(): array
{
    return json_decode(
        file_get_contents(base_path('tests/Fixtures/tvmaze-show-1.json')),
        true,
        512,
        JSON_THROW_ON_ERROR,
    );
}

beforeEach(function () {
    Http::fake(function (Request $request) {
        $path = parse_url($request->url(), PHP_URL_PATH);

        if ($path === '/shows/1') {
            return Http::response(tvMazeShowOneFixture());
        }

        if ($path === '/shows/999999') {
            return Http::response([], 404);
        }

        throw new RuntimeException("Unexpected TVMaze URL: {$path}");
    });
});

test('returns the detail of a series', function () {
    $this->getJson('/api/series/1')
        ->assertOk()
        ->assertJsonPath('data.id', 1)
        ->assertJsonPath('data.name', 'Under the Dome')
        ->assertJsonPath('data.type', 'Scripted')
        ->assertJsonPath('data.language', 'English')
        ->assertJsonPath('data.genres', ['Drama', 'Science-Fiction', 'Thriller'])
        ->assertJsonPath('data.status', 'Ended')
        ->assertJsonPath('data.runtime', 60)
        ->assertJsonPath('data.average_runtime', 60)
        ->assertJsonPath('data.premiered', '2013-06-24')
        ->assertJsonPath('data.ended', '2015-09-10')
        ->assertJsonPath('data.rating', 6.6)
        ->assertJsonPath('data.network.name', 'CBS')
        ->assertJsonPath('data.image.medium', 'https://static.tvmaze.com/uploads/images/medium_portrait/610/1525272.jpg')
        ->assertJsonPath('data.schedule.time', '22:00')
        ->assertJsonPath('data.schedule.days', ['Thursday'])
        ->assertJsonPath('data.externals.imdb', 'tt1553656');
});

test('returns not found when the series does not exist', function () {
    $this->getJson('/api/series/999999')
        ->assertNotFound()
        ->assertExactJson(['message' => 'TVMaze series 999999 was not found.']);
});

test('validates when the series id is not numeric', function () {
    $this->getJson('/api/series/ee')
        ->assertUnprocessable()
        ->assertExactJson([
            'message' => 'The id field must be an integer.',
            'errors' => [
                'id' => ['The id field must be an integer.'],
            ],
        ]);

    Http::assertNothingSent();
});

test('validates when the series id is less than one', function () {
    $this->getJson('/api/series/0')
        ->assertUnprocessable()
        ->assertJsonPath('errors.id.0', 'The id field must be at least 1.');

    Http::assertNothingSent();
});

test('fails when the fake receives an unexpected TVMaze URL', function () {
    expect(fn () => app(TvMazeService::class)->find(2))
        ->toThrow(RuntimeException::class, 'Unexpected TVMaze URL: /shows/2');
});
