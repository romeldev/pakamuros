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

use Illuminate\Support\Facades\Route;

Route::prefix('repositorio')->group(function() {
    Route::get('/', 'RepositorioController@index');
    Route::get('/resources', 'ResourceController@index');
    Route::get('/ips/docs', 'IpsController@docs');
    Route::get('/ips/bundle/{id}', 'IpsController@bundle');
    Route::get('/ips/docs-count', 'IpsController@docsCount');
});
