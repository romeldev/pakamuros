<?php
Route::group(['prefix' => 'hospitalizacion', 'namespace' => 'Hospitalizacion\Reportes'], function ()
{
    Route::get('reporte/relacion_camas', 'RelacionCamasController@reporte');
});
