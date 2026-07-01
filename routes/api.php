<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use app\Http\Controllers\BlogController;

// Route::get('/user', function (Request $request) {
//     return $request->user();
// })->middleware('auth:sanctum');

// Route::get('/users', function() {
//     return response()->json([
//         'success'=> true,
//         'data'=> "Hello Delegates"
//     ]);
// });

// Route::post('/blogs', [BlogController::class, 'index']);
Route::resource('/blogs', BlogController::class);