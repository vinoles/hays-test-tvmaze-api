<?php

namespace App\Services;

use App\Exceptions\TvMazeInvalidResponseException;
use App\Exceptions\TvMazeNotFoundException;
use App\Exceptions\TvMazeRateLimitedException;
use App\Exceptions\TvMazeUnavailableException;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;

class TvMazeService
{
    /**
     * @return array<int, array<string, mixed>>
     */
    public function search(string $query): array
    {
        $response = $this->request('/search/shows', ['q' => $query]);

        if (! $response->successful()) {
            if ($response->status() === 429) {
                throw new TvMazeRateLimitedException('TVMaze rate limit exceeded.');
            }

            throw new TvMazeUnavailableException('TVMaze search is unavailable.');
        }

        $payload = $response->json();

        if (! is_array($payload)) {
            throw new TvMazeInvalidResponseException('TVMaze returned an invalid search response.');
        }

        return array_values(array_filter(array_map(
            fn (mixed $result): ?array => is_array($result)
                && is_array($result['show'] ?? null)
                ? $this->normalizeShow($result['show'])
                : null,
            $payload,
        )));
    }

    /**
     * @return array<string, mixed>
     */
    public function find(int $id): array
    {
        $response = $this->request("/shows/{$id}");

        if ($response->status() === 404) {
            throw new TvMazeNotFoundException("TVMaze series {$id} was not found.");
        }

        if (! $response->successful()) {
            if ($response->status() === 429) {
                throw new TvMazeRateLimitedException('TVMaze rate limit exceeded.');
            }

            throw new TvMazeUnavailableException('TVMaze detail is unavailable.');
        }

        $payload = $response->json();

        if (! is_array($payload) || ! isset($payload['id'], $payload['name'])) {
            throw new TvMazeInvalidResponseException('TVMaze returned an invalid detail response.');
        }

        return $this->normalizeShow($payload);
    }

    private function request(string $uri, array $query = []): mixed
    {
        try {
            return Http::tvmaze()->get($uri, $query);
        } catch (ConnectionException $exception) {
            throw new TvMazeUnavailableException('TVMaze could not be reached.', previous: $exception);
        }
    }

    /**
     * @param  array<string, mixed>  $show
     * @return array<string, mixed>
     */
    private function normalizeShow(array $show): array
    {
        return [
            'id' => $show['id'] ?? null,
            'name' => $show['name'] ?? null,
            'type' => $show['type'] ?? null,
            'language' => $show['language'] ?? null,
            'genres' => $show['genres'] ?? [],
            'status' => $show['status'] ?? null,
            'runtime' => $show['runtime'] ?? null,
            'average_runtime' => $show['averageRuntime'] ?? null,
            'premiered' => $show['premiered'] ?? null,
            'ended' => $show['ended'] ?? null,
            'official_site' => $show['officialSite'] ?? null,
            'image' => $show['image'] ?? null,
            'summary' => $show['summary'] ?? null,
            'rating' => $show['rating']['average'] ?? null,
            'network' => $show['network'] ?? null,
            'web_channel' => $show['webChannel'] ?? null,
            'schedule' => $show['schedule'] ?? null,
            'externals' => $show['externals'] ?? null,
        ];
    }
}
