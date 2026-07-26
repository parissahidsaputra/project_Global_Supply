<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\PublicApiController;

Route::get('/countries', [PublicApiController::class, 'countries']);
Route::get('/risk', [PublicApiController::class, 'risk']);
Route::get('/ports', [PublicApiController::class, 'ports']);
Route::get('/news', [PublicApiController::class, 'news']);
Route::get('/currency', [PublicApiController::class, 'currency']);
