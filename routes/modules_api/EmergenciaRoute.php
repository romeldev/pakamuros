<?php
Route::group(['prefix' => 'emergencia', 'namespace' => 'Emergencia'], function () {
    Route::post('orden_medica/search', 'OrdenMedicaController@search');
});
