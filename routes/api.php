<?php

use App\Http\Controllers\ProductController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


Route::controller(ProductController::class)->group(function(){
    Route::get('products', 'list');
    Route::post('products', 'store');
    Route::put('products/{product}', 'update');
    Route::delete('products/{product}', 'destroy');
});
