<?php
Route::group(['prefix' => 'hospitalizacion', 'namespace' => 'Hospitalizacion\Reportes'], function ()
{
    // Reporte: Relacion de camas
    Route::post('/relacion_camas/index', 'RelacionCamasController@index');
});
