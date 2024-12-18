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

Route::prefix('epidemio')->group(function() {
    Route::get('/common', 'CommonController@index');

    Route::get('/diabetes/{cuenta}/atencion', 'DiabetesController@atencion');
    Route::put('/diabetes/{cuenta}/seguimiento', 'DiabetesController@seguimiento');
    Route::put('/diabetes/{cuenta}/captacion', 'DiabetesController@captacion');
    Route::put('/diabetes/{cuenta}/laboratorio', 'DiabetesController@laboratorio');
    Route::put('/diabetes/{cuenta}/comorbilidad', 'DiabetesController@comorbilidad');
    Route::put('/diabetes/{cuenta}/complicacion', 'DiabetesController@complicacion');
    Route::put('/diabetes/{cuenta}/tratamiento', 'DiabetesController@tratamiento');
    Route::put('/diabetes/{cuenta}/adicionales', 'DiabetesController@datosAdicionales');
    Route::put('/diabetes/{cuenta}/send', 'DiabetesController@send');
    Route::apiResource('diabetes', 'DiabetesController')->only(['index', 'show', 'store', 'destroy' ])->parameters(['diabetes' => 'diabetes']);

        Route::group(['prefix' => 'reportes'], function () {
            Route::get('records', 'DiabetesController@records');
            Route::get('filter', 'DiabetesController@filters');
            Route::get('{type}', 'DiabetesController@donwload');
           
        });

  
});
