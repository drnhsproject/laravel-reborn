<?php

use App\Http\Controllers\ProductController;
use App\Tool\ToolController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


Route::apiResource('/products', ProductController::class);

Route::apiResource('/tools', ToolController::class);

Route::controller(ToolController::class)
    ->prefix('tools')
    ->group(function () {
        Route::delete('/soft-delete/{id}', 'softDelete');
    });
