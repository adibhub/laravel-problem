<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\frontend\HomeController ;

Route::get('/', function () {
    return view('welcome');
});

Route::name('frontend.')->group(function(){

    Route::get('/',[HomeController::class, 'homepage'])->name('home');
});

