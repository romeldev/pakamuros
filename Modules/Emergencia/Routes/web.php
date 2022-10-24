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

use App\Classes\RENIEC;

Route::prefix('emergencia')->group(function() {

    Route::get('/common', 'CommonController@index');

    Route::get('/test', 'TestController@index');

    Route::get('/admision/meta-ingreso', 'AtencionControllerOId@metaIngreso');

    Route::get('/admision/atenciones', 'AtencionControllerOId@atenciones');
    Route::get('/admision/atenciones/{IdAtencion}', 'AtencionControllerOId@show');
    Route::get('/admision/meta', 'AtencionControllerOId@metaData');
    Route::get('/admision/buscar-paciente', 'AtencionControllerOId@buscarPaciente');


    Route::apiResource('/atenciones', 'AtencionController')->parameters([
        'atenciones' => 'atencion'
    ]);

    Route::apiResource('/admisiones', 'AdmisionController')->parameters([
        'admisiones' => 'atencion'
    ]);
    Route::get('/admisiones/{atencion}/bill', 'AdmisionController@bill');
    Route::get('/admisiones/{atencion}/historia', 'AdmisionController@historia');


    Route::get('/atenciones/{atencion}/info', 'AtencionController@info');
    Route::get('/atenciones/{atencion}/info-estancias', 'AtencionController@infoEstancias');


    // ANAMNESIS
    Route::get('/atenciones/{IdAtencion}/anamnesis', 'AtencionController@getAnamnesis');
    Route::post('/atenciones/{IdAtencion}/anamnesis', 'AtencionController@saveAnamnesis');


    Route::get('/atenciones/{atencion}/en-receta', 'AtencionController@showEnReceta');

    Route::post('/atenciones/validate-agregar-transf', 'AtencionController@validateAddTransf');
    Route::post('/admision/validar-infeccion-intrahos', 'AtencionControllerOId@validarInfeccionIntrahos');


    Route::get('/transferencias', 'TransferenciaController@index');
    Route::post('/transferencias', 'TransferenciaController@store');
    Route::delete('/transferencias/{IdEstancia}', 'TransferenciaController@destroy');

    Route::post('/transferencias/{IdEstancia}/recibir', 'TransferenciaController@recibir');


    //OK
    Route::apiResource('/pacientes', 'PacienteController');
    Route::get('/pacientes/buscar/reniec-local', 'PacienteController@buscarReniecLocal');
    Route::get('/pacientes/{paciente}/show-in-atencion', 'PacienteController@showInAtencion');
    Route::get('/pacientes/{paciente}/info', 'PacienteController@info');

    //RECETA
    Route::get('/recetas', 'RecetaController@index');
    Route::post('/recetas', 'RecetaController@store');
    Route::put('/recetas', 'RecetaController@update');

    Route::get('/recetas/header/meta', 'RecetaController@getHeaderMeta');

    // DIAGNOSTICOS
    Route::apiResource('/atencion-diagnosticos', 'AtencionDiagnosticoController')->parameters([
    ]);

    // ESTANCIAS
    Route::apiResource('/estancias', 'EstanciaController')->parameters([
        'estancias' => 'estancia'
    ])->only(['index', 'store', 'show', 'destroy']);
    Route::put('/estancias/{estancia}/receive', 'EstanciaController@receive');


    // TRIAJES
    Route::apiResource('/triajes', 'TriajeController');


    Route::get('/usuario-romel', function() {
        return response()->json([
            'name' => 'Romel',
            'phone' => '987654321',
        ]);
    });

    Route::get('/consulta-reniec', function() {
        
        $persona = (array) RENIEC::searchDNI(request()->dni);

        
        if(count($persona)) {
            $data = ['status' => true, 'source' => 'RENIEC', 'data' => $persona ];
        }else {
            $data = [ 'status' => true, 'source' => null, 'data' => null ];
        }

        return response()->json($data);
    });




});
