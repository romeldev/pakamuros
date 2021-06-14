<?php
Route::group(['prefix' => 'soporte', 'namespace' => 'Soporte'], function () {
    Route::post('reprogramacion', 'ReprogramacionController@reprogramacion_cita');
});
