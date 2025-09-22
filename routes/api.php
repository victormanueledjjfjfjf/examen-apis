<?php

use App\Http\Controllers\Api\ProductApiController;
use App\Http\Controllers\Api\CategoryApiController; // cambiar segun el controlador
use App\Http\Controllers\Api\StatusApiController;
use App\Http\Controllers\Api\PlanApiController;
use App\Http\Controllers\Api\UserApiController;


use Illuminate\Support\Facades\Route;


Route::apiResource('categories', CategoryApiController::class); //cambiar segun el controlador
Route::apiResource('statuses', StatusApiController::class); 
Route::apiResource('plans', PlanApiController::class);
Route::apiResource('users', UserApiController::class);
