<?php

use Illuminate\Support\Facades\Route;
use App\Http\Middleware\IsAuth;

Route::namespace('\App\Http\Controllers')->group(function () {
    Route::get('/', 'MainController@welcome');
    Route::get('/admin', 'MainController@admin');
});

Route::middleware('guest')->namespace('\App\Http\Controllers')->group(function () {
    Route::get('/login', 'MainController@login');
    Route::post('/login', 'AuthController@postSignin');

    Route::get('/registration', 'MainController@registration');
    Route::post('/registration', 'AuthController@postSignup');
});

Route::middleware([IsAuth::class])->namespace('\App\Http\Controllers')->group(function () {
    Route::get('/logout', 'AuthController@postSignout');
});
