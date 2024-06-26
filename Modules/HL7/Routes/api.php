<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

// Route::middleware('auth:api')->get('/hl7', function (Request $request) {
//     return $request->user();
// });


Route::prefix('hl7')->group(function () {
    Route::post('receive', 'HL7Controller@receive');
    // Route::post('/hl7', 'HL7Controller@store');
    Route::post('/hl7/test', 'HL7Controller@test');
});

