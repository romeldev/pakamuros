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


Route::get('/oauth/pdf/example.pdf', function () {
    $path = public_path('example/firmador-componente-web.pdf');
    return response()->file($path);
});

Route::middleware('auth:api2')->get('/oauth/user', 'AccountController@user');
Route::middleware('auth:api2')->get('/oauth/legacy-user', 'AccountController@legacyUser');

Route::middleware('client')->get('/oauth/test-client-credentials', function (Request $request) {
    return response()->json([
        'message' => 'This is a test route for client credentials grant. Success!',
    ]);
});