<?php

Route::group(['prefix' => 'laboratorio','middleware'=>'auth'], function () {
    Route::group(['prefix' => 'reports/produccion/servicio', 'namespace' => 'Reports'], function () {
        Route::get('filter', 'ProductionPerServiceController@filter');
        Route::get('records', 'ProductionPerServiceController@records');
        Route::get('excel', 'ProductionPerServiceController@excel');
    });
    Route::get('rust', 'TestController@test');
});
