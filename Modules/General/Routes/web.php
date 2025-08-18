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

Route::prefix('general')->group(function () {

    Route::get('/common', 'CommonController@index');
    Route::post('/regulalizar-codigo-siga', 'CommonController@regularizarCodigosSiga');

    Route::apiResource('diagnosticos', 'DiagnosticoController');
    Route::apiResource('sem', 'SemController');
    Route::apiResource('tareas-programadas', 'TareaProgramadaController')->only(['index', 'store', 'show', 'update', 'destroy'])->parameter('tareas-programadas', 'tareaProgramada');
    Route::apiResource('transaccion', 'TransactionController')->only(['index', 'destroy']);
    
});
