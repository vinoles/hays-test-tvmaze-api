<?php

namespace App\Http\Resources\Api\Series;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @property-read array<string, mixed> $resource
 */
class SeriesResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @scramble-return array{
     *     id: int|null,
     *     name: string|null,
     *     type: string|null,
     *     language: string|null,
     *     genres: array<int, string>,
     *     status: string|null,
     *     runtime: int|null,
     *     average_runtime: int|null,
     *     premiered: string|null,
     *     ended: string|null,
     *     official_site: string|null,
     *     image: array{medium?: string|null, original?: string|null}|null,
     *     summary: string|null,
     *     rating: int|float|null,
     *     network: array{
     *         id?: int|null,
     *         name?: string|null,
     *         country?: array{
     *             name?: string|null,
     *             code?: string|null,
     *             timezone?: string|null
     *         }|null,
     *         officialSite?: string|null
     *     }|null,
     *     web_channel: array<string, mixed>|null,
     *     schedule: array{time?: string|null, days?: array<int, string>}|null,
     *     externals: array{
     *         tvrage?: int|null,
     *         thetvdb?: int|null,
     *         imdb?: string|null
     *     }|null
     * }
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->resource['id'],
            'name' => $this->resource['name'],
            'type' => $this->resource['type'],
            'language' => $this->resource['language'],
            'genres' => $this->resource['genres'],
            'status' => $this->resource['status'],
            'runtime' => $this->resource['runtime'],
            'average_runtime' => $this->resource['average_runtime'],
            'premiered' => $this->resource['premiered'],
            'ended' => $this->resource['ended'],
            'official_site' => $this->resource['official_site'],
            'image' => $this->resource['image'],
            'summary' => $this->resource['summary'],
            'rating' => $this->resource['rating'],
            'network' => $this->resource['network'],
            'web_channel' => $this->resource['web_channel'],
            'schedule' => $this->resource['schedule'],
            'externals' => $this->resource['externals'],
        ];
    }
}
