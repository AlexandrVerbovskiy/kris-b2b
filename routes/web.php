<?php

use Illuminate\Support\Facades\Route;
use App\Http\Middleware\IsAuth;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/admin', function () {
    return view('admin');
});

Route::middleware('guest')->namespace('\App\Http\Controllers')->group(function () {
    Route::get('/login', function () {
        return view('auth.login');
    });
    Route::post('/login', 'AuthController@postSignin');

    Route::get('/registration', function () {
        return view('auth.registration');
    });
    Route::post('/registration', 'AuthController@postSignup');
});

Route::middleware([IsAuth::class])->namespace('\App\Http\Controllers')->group(function () {
    Route::post('/logout', 'AuthController@postSignout');
});
