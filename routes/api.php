<?php

use App\Http\Controllers\Api\Series\SearchSeriesController;
use App\Http\Controllers\Api\Series\ShowSeriesController;
use Illuminate\Support\Facades\Route;

Route::get('/series', SearchSeriesController::class);
Route::get('/series/{id}', ShowSeriesController::class)->whereNumber('id');
