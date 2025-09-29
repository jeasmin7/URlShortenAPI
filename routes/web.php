<?php

use Illuminate\Support\Facades\Route;
//use App\Http\Controllers\UrlManager;
use App\Http\Controllers\RedirectController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/{url:short_code}', RedirectController::class);

