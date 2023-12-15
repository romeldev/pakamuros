<?php

use Illuminate\Http\Request;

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

// Route::middleware('auth:api')->get('/common', function (Request $request) {
//     return $request->user();
// });

Route::prefix('common')->group(function () {
    Route::post('/hl7', 'HL7Controller@store');
    Route::post('/hl7/test', 'HL7Controller@test');
});
