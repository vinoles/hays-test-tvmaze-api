<?php

namespace App\Http\Resources\Api\Series;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SeriesResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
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
