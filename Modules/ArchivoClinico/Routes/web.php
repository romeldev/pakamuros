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

Route::prefix('archivoclinico')->group(function() {
    Route::get('files/stream', 'HCFilesController@stream');
    Route::resource('files', HCFilesController::class);
    Route::get('common', 'CommonController@index');
    Route::resource('archivero', ArchiveroController::class);
    Route::resource('cita-asignada', CitaAsignadaController::class);
    Route::post('cita-asignada/motivo', 'CitaAsignadaController@motivoStore');
    // Route::group(['prefix' => 'archivero'], function () {
    //     Route::get('filter', 'ArchiveroController@filter');
    //     Route::get('', 'ArchiveroController@records');
    // });
});
