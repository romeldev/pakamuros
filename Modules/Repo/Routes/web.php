<?php

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::prefix('repo')->group(function() {
    Route::get('/main', 'MainController@index');
    Route::get('/main/maestras', 'MainController@maestras');
    Route::get('/main/escalas', 'MainController@escalas');
    Route::get('/ubigeo', 'UbigeoController@index');
    Route::get('/fact', 'FactController@index');
    Route::get('/farm', 'FarmController@index');
});
