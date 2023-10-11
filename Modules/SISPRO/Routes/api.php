<?php

use App\SIGH\Models\Common\Empleado;
use App\SIGH\Models\Common\Receta;
use App\SIGH\Models\Common\RecetaFarm;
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

Route::middleware('auth:api')->get('/sispro', function (Request $request) {
    return $request->user();
});

Route::get('/sispro/actualiza-despacho-receta-fua', function(Request $request) {
    // return "hola";

    return Receta::find($request->IdReceta);
});

//crear un archivo de texto con el contenido del request con el nombre de timestamp
    // $file = fopen("actualiza-despacho-receta-fua.txt", "w");
    // fwrite($file, json_encode($request->all()));
    // fclose($file);
