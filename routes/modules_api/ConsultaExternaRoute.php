<?php
Route::group(['prefix' => 'consulta_externa', 'namespace' => 'ConsultaExterna'], function () {
    Route::post('atencion_medica/search', 'AtencionMedicaController@search');
    Route::post('atencion_medica/pdf/{atencion}', 'AtencionMedicaController@pdf');
});
