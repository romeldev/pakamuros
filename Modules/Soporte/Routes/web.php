<?php

Route::group(['prefix' => 'soporte'], function () {
    Route::post('reprogramacion', 'ReprogramacionController@reprogramacion_cita');
});
