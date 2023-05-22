<?php

Route::get('oxigeno/produccion/guia/pdf/{produccion}', 'ProduccionController@export_guia_pdf');
Route::get('oxigeno/reporte/{tipo_reporte}', 'ReporteOxigenoController@exportar_excel');
Route::get('oxigeno/trasiego/guia/pdf/{id}', 'TrasiegoController@export_guia_pdf');
Route::get('oxigeno/prescripcion/reporte/fecha', 'PrescripcionController@reporteProduccionDiaria')->middleware('auth');
Route::get('oxigeno/prescripcion/reporte/fecha-detallado', 'PrescripcionController@reporteProduccionDiariaDetallado')->middleware('auth');
Route::get('oxigeno/prescripcion/reporte/paciente', 'PrescripcionController@reportePaciente')->middleware('auth');

//Movimiento contenedor
Route::get('oxigeno/movimiento-contenedor/report', 'MovimientoContenedorController@report')->middleware('auth');
