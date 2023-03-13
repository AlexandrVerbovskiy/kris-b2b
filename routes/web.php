<?php

use Illuminate\Support\Facades\Route;
use App\Http\Middleware\IsAuth;

Route::namespace('\App\Http\Controllers')->group(function () {
    Route::get('/', 'MainController@index');
});

Route::middleware('guest')->namespace('\App\Http\Controllers')->group(function () {
    Route::get('/login', 'MainController@login');
    Route::post('/login', 'AuthController@postSignin');

    Route::get('/registration', 'MainController@registration');
    Route::post('/registration', 'AuthController@postSignup');
});

Route::middleware([IsAuth::class])->namespace('\App\Http\Controllers')->group(function () {
    Route::get('/logout', 'AuthController@postSignout');
    Route::get('/options', 'MainController@options');
    Route::post('/save-option', 'MainController@changeOption');
    Route::post('/save-structure-field', 'MainController@changeStructureField');
    Route::post('/remove-structure-field', 'MainController@removeStructureField');
    Route::get('/admin', 'MainController@admin');
});
