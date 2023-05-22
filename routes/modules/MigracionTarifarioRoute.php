<?php
Route::prefix('migracion')->group( function () {

    Route::name('migracion.')->group( function ()
    {
        Route::get('iniciar', 'MigracionTarifario\MigracionTarifarioController@migrar');
        Route::get('estado', 'MigracionTarifario\MigracionTarifarioController@status');
        Route::get('clonar_consulta', 'MigracionTarifario\MigracionTarifarioController@clonarProductosConsulta');
    });
});
