<?php

Route::prefix('enfermeria')->group(function() {

    Route::get('common', 'CommonController@index');

    Route::get('camas', 'GestionCamaController@index');
    Route::get('camas/transferencias-pendientes', 'GestionCamaController@transferenciasPedientes');
    Route::post('camas/recibir-transferencia', 'GestionCamaController@recibirTransferencia');

    Route::apiResource('atenciones', 'AtencionController')->only(['index', 'show'])->parameters(['atenciones' => 'atencion']);

    Route::apiResource('signos-vitales', 'SignoVitalController')->parameters([
        'signos-vitales' => 'signoVital'
    ]);
    Route::apiResource('notas-enfermeria', 'NotaEnfermeriaController')->parameters([
        'notas-enfermeria' => 'notaEnfermeria'
    ]);


    Route::apiResource('evoluciones', 'EvolucionController')->parameters([
        'evoluciones' => 'evolucion'
    ]);

    Route::apiResource('solicitudes-insumos', 'SolicitudInsumoController')->parameters([
        'solicitudes-insumos' => 'solicitudInsumo'
    ]);
    Route::get('solicitudes-insumos/{solicitudInsumo}/ticket', 'SolicitudInsumoController@ticket');

    Route::get('kardex-recetas', 'KardexController@recetas');

    Route::apiResource('kardex', 'KardexController')->parameters([
        'kardex' => 'kardex'
    ]);

    Route::apiResource('kardex-registros', 'KardexRegistroController')->parameters([
        'kardex-registros' => 'kardexRegistro'
    ]);

});
