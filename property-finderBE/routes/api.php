<?php

use App\Models\Property;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PropertyController;



Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

//Route::any('/properties', function () {
    //return response()->json(['message' => 'Method Not Allowed'], 405);
//}); this was being called simultaneously
Route::get('/properties', [PropertyController::class, 'index'])->name('properties.search');

