<?php
Route::group(['prefix' => 'consulta_externa', 'namespace' => 'ConsultaExterna'], function () {
    Route::get('atencion_medica/pdf/{atencion}', 'AtencionMedicaController@pdf');
    Route::get('receta/pdf/{atencion}', 'AtencionMedicaController@recetaPdf');
});
