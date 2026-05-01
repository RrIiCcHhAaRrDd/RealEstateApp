<?php

use App\Http\Controllers\PropertyController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// Route::any('/properties', function () {
// return response()->json(['message' => 'Method Not Allowed'], 405);
// }); this was being called simultaneously
Route::get('/properties', [PropertyController::class, 'index'])->name('properties.search'); //'index' is used for displaying a list of resources
Route::get('/properties/{id}', [PropertyController::class, 'show'])->name('properties.show'); // 'show' is used for displaying a single resource, in this case a property with the specified id
