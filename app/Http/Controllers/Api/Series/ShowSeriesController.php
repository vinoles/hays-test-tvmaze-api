<?php

namespace App\Http\Controllers\Api\Series;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Series\ShowSeriesRequest;
use App\Http\Resources\Api\Series\SeriesResource;
use App\Services\TvMazeService;

class ShowSeriesController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(ShowSeriesRequest $request, TvMazeService $service): SeriesResource
    {
        return new SeriesResource($service->find($request->validated('id')));
    }
}
