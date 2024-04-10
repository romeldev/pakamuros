<?php
use Illuminate\Support\Facades\Route;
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

/*Route::prefix('his')->group(function() {
    Route::get('/', 'HisController@index');
});*/

Route::prefix('His')->group(function () {
    //Route::get('atenciones/{atencion}', 'CommonController@atencion');
    Route::get('common', 'CommonController@index');
});