<?php

namespace App\Http\Controllers\Api\Series;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Series\ShowSeriesRequest;
use App\Http\Resources\Api\Series\SeriesResource;
use App\Services\TvMazeService;
use Dedoc\Scramble\Attributes\PathParameter;
use Dedoc\Scramble\Attributes\Response;

class ShowSeriesController extends Controller
{
    /**
     * Handle the incoming request.
     */
    #[PathParameter('id', description: 'TVMaze series identifier.', type: 'integer')]
    #[Response(404, description: 'The requested series does not exist.', type: 'array{message: string}')]
    #[Response(502, description: 'TVMaze returned an invalid detail response.', type: 'array{message: string}')]
    #[Response(503, description: 'TVMaze detail is unavailable.', type: 'array{message: string}')]
    public function __invoke(ShowSeriesRequest $request, TvMazeService $service): SeriesResource
    {
        return new SeriesResource($service->find($request->validated('id')));
    }
}
