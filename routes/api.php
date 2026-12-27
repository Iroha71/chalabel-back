<?php

use App\Http\Controllers\CharacterController;
use App\Http\Controllers\PersonalityController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::middleware('auth:api')->group(function () {
    Route::get('/user', fn (Request $request) => $request->user());
    Route::group(['prefix' => 'personalities', 'as' => 'personalities.'], function () {
        Route::get('/', [PersonalityController::class, 'index'])->name('index');
    });
    Route::group(['prefix' => 'characters', 'as' => 'characters.'], function () {
        Route::get('/', [CharacterController::class, 'index'])->name('index');
    });
});
