<?php

use App\Http\Controllers\GameController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::prefix('/games')->group(function() {


    Route::get('/', [GameController::class, 'index'])->name('games.index');
    Route::get('/{id}', [GameController::class, 'show'])->name('games.show')->whereNumber('id');

    Route::middleware('auth:sanctum')->group(function () {
        Route::delete('/{id}', [GameController::class, 'delete'])->name('games.delete')->whereNumber('id');
        Route::post('/', [GameController::class, 'store'])->name('games.store');
        Route::put('/{id}', [GameController::class, 'update'])->name('games.update')->whereNumber('id');
    });
});