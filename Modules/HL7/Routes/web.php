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

Route::prefix('hl7')->group(function() {
    Route::get('common', 'CommonController@index');
    Route::post('send', 'HL7Controller@send');
    Route::post('receive', 'HL7Controller@receive');
    Route::post('orm', 'HL7Controller@store');
    Route::apiResource('hl7', 'HL7Controller')->only(['index', 'show'])->parameters(['hl7' => 'hl7']);
});
