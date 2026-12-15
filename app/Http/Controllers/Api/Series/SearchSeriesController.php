<?php

namespace App\Http\Controllers\Api\Series;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Series\SearchSeriesRequest;
use App\Http\Resources\Api\Series\SeriesResource;
use App\Services\TvMazeService;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class SearchSeriesController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(SearchSeriesRequest $request, TvMazeService $service): AnonymousResourceCollection
    {
        return SeriesResource::collection($service->search($request->validated('search')));
    }
}
