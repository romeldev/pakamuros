<?php
Route::group(['prefix' => 'emergencia', 'namespace' => 'Emergencia'], function () {
    Route::get('orden_medica/pdf/{atencion}/{fecha}', 'OrdenMedicaController@pdf');
    Route::get('test/{atencion}', 'ZebraPrinterController@test');
});
