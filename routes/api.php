<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\UrlManager;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
 use App\Http\Controllers\UrlShortenerController;


 Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

//before login

Route::post('/register',[AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::get('/login', fn () => response()->json(['message' => 'Please login'], 401))->name('login');
//Route::get('/shorten', [UrlManager::class, 'shorten']);
//after login

Route::middleware(['auth:sanctum'])->group(function(){
      Route::post("/logout",[AuthController::class,'logout']);
      Route::get("/profile",[AuthController::class,'profile']);
});

 

    Route::middleware('auth:sanctum')->group(function () {
        Route::post('/shorten', [UrlShortenerController::class, 'store']);
        Route::get('/my-urls', [UrlShortenerController::class, 'index']);
    });
