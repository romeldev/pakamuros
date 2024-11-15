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

/*Route::prefix('his')->group(function() {
    Route::get('/', 'HisController@index');
    Route::post('registrar', 'HisController@registrar');
    Route::get('config', 'HisController@hisearAtencion');
    Route::get('atencion', 'HisController@atencion');
    Route::get('his-atencion', 'HisController@hisAtencion');
    Route::get('delete', 'HisController@delete');
    Route::get('atenciones', 'HisController@index');
    Route::get('reporte/pdf', 'HisController@reporteHis');
    Route::get('select-actividad', 'HisController@actividades');

    Route::apiResource('/otra-actividad', 'OtraActividadController')->parameters([
        'otra-actividad' => 'otraActividad'
    ]);

});*/
Route::prefix('his')->group(function() {
    Route::get('common', 'CommonController@index');
    Route::apiResource('/atenciones-his', 'HisController')->parameters([
        'atenciones-his' => 'his'
    ]);
    Route::post('registrar', 'HisController@registrar');
    Route::get('config', 'HisController@hisearAtencion');
    Route::get('atencion', 'HisController@atencion');
    Route::get('reporte/pdf', 'HisController@reporteHis');
    Route::get('select-actividad', 'HisController@actividades');

    Route::apiResource('/otra-actividad', 'OtraActividadController')->parameters([
        'otra-actividad' => 'otraActividad'
    ]);

});
