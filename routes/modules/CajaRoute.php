<?php
Route::prefix('caja')->group( function () {

    Route::name('caja.')->group( function () {

        Route::get('reporte_diario', 'Caja\ReporteCajaController@reporte_diario')->name('reporte_diario');
        Route::post('reporte_diario', 'Caja\ReporteCajaController@reporte_diario');
        Route::get('reporte_diario/{idCajaGestion}', 'Caja\ReporteCajaController@pdf_reporte_diario')->name('pdf_reporte_diario');
    });
});
