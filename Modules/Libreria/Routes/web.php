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

Route::prefix('libreria')->group(function() {
    Route::get('common', 'CommonController@index');
    Route::apiResource('file', 'LibFileController')->only(['index', 'show', 'store', 'update', 'destroy'])->parameters(['file' => 'libFile']);
});
