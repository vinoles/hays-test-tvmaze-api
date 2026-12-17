<?php

use App\Exceptions\TvMazeInvalidResponseException;
use App\Exceptions\TvMazeNotFoundException;
use App\Exceptions\TvMazeRateLimitedException;
use App\Exceptions\TvMazeUnavailableException;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        api: __DIR__ . '/../routes/api.php',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        //
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->render(function (TvMazeNotFoundException $exception): JsonResponse {
            return response()->json(['message' => $exception->getMessage()], 404);
        });

        $exceptions->render(function (TvMazeUnavailableException $exception): JsonResponse {
            return response()->json(['message' => $exception->getMessage()], 503);
        });

        $exceptions->render(function (TvMazeRateLimitedException $exception): JsonResponse {
            return response()->json(['message' => $exception->getMessage()], 429);
        });

        $exceptions->render(function (TvMazeInvalidResponseException $exception): JsonResponse {
            return response()->json(['message' => $exception->getMessage()], 502);
        });

        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );
    })->create();
