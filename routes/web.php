<?php

use Illuminate\Support\Facades\Route;
use App\Http\Middleware\IsAuth;

Route::namespace('\App\Http\Controllers')->group(function () {
    Route::get('/', 'MainController@index');
    Route::post('/save-distributor-5-cookies', 'Distributors@saveDistributor5Cookie');
    Route::post('/save-distributor-5-error', 'Distributors@saveDistributor5Error');
});

Route::middleware('guest')->namespace('\App\Http\Controllers')->group(function () {
    Route::post('/ragic-test', 'MainController@ragicTest');
    Route::get('/ragic-test', 'MainController@ragicTest');
    Route::get('/login', 'MainController@login');
    Route::post('/login', 'AuthController@postSignin');

    //Route::get('/afsaffhdhdhsrvtvq345dwetvvewftdev325vrtycw4fc34635', 'MainController@registration');
    //Route::post('/afsaffhdhdhsrvtvq345dwetvvewftdev325vrtycw4fc34635', 'AuthController@postSignup');
});

Route::middleware([IsAuth::class])->namespace('\App\Http\Controllers')->group(function () {
    Route::get('/logout', 'AuthController@postSignout');
    Route::get('/settings', 'MainController@settings');
    Route::get('/generate-api-key', 'MainController@regenerateApiKey');
    Route::post('/save-option', 'MainController@changeOption');
    Route::post('/save-distributor-name', 'MainController@changeDistributorName');
    Route::post('/save-structure-field', 'MainController@changeStructureField');
    Route::post('/save-relation', 'MainController@changeRelation');
    Route::post('/remove-relation', 'MainController@removeRelation');
    Route::post('/remove-structure-field', 'MainController@removeStructureField');
    Route::get('/admin', 'MainController@index');
    Route::get('/distributor1-activate', 'Distributors@distributor1');
    Route::get('/distributor2-activate', 'Distributors@distributor2');
    Route::get('/distributor3-activate', 'Distributors@distributor3');
    Route::get('/distributor4-activate', 'Distributors@distributor4');
    Route::get('/distributor5-activate', 'Distributors@distributor5');
    Route::get('/get-distributor-status/{id}', 'Distributors@getDistributorStatus');
    //Route::get('/r143532r233245c232', 'MainController@truncateUsers');
});
