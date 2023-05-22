<?php

Route::post('oxigeno/marca/select', 'MarcaController@select');
Route::post('oxigeno/tipo_contenedor/select', 'TipoContenedorController@select');
Route::post('oxigeno/tipo_propietario/select', 'TipoPropietarioController@select');
Route::post('oxigeno/contenedor/search', 'ContenedorController@search');
Route::post('oxigeno/contenedor/select-from-hospital', 'ContenedorController@selectFromHospitalJaen');
Route::post('oxigeno/contenedor/show', 'ContenedorController@show');
Route::post('oxigeno/contenedor/store', 'ContenedorController@store');
Route::post('oxigeno/contenedor/update', 'ContenedorController@update');
Route::post('oxigeno/contenedor/baja', 'ContenedorController@baja');

// Servicios
Route::post('oxigeno/servicio/select', 'ServicioController@select');

// Consumo
Route::post('oxigeno/contenedor/select', 'ContenedorController@select');
Route::post('oxigeno/movimiento/search', 'MovimientoController@search');
Route::post('oxigeno/tipo_movimiento/select', 'TipoMovimientoController@select');
Route::post('oxigeno/tipo_receta/select', 'TipoRecetaController@select');
Route::post('oxigeno/medico/search', 'MedicoController@search');
Route::post('oxigeno/carta_garantia/store', 'CartaGarantiaController@store');
Route::post('oxigeno/movimiento/consumo/store', 'MovimientoController@storeConsumo');
Route::post('oxigeno/movimiento/show', 'MovimientoController@show');
Route::post('oxigeno/movimiento/consumo/baja', 'MovimientoController@bajaConsumo');
Route::post('oxigeno/movimiento/consumo/devolucion', 'MovimientoController@devolucionConsumo');
Route::post('oxigeno/movimiento/consumo/retornar', 'MovimientoController@retornar');

// Ingreso
Route::post('oxigeno/movimiento/ingreso/store', 'MovimientoController@storeIngreso');
Route::post('oxigeno/movimiento/ingreso/baja', 'MovimientoController@bajaIngreso');

// Produccion
Route::post('oxigeno/produccion/search', 'ProduccionController@search');
Route::post('oxigeno/produccion/store', 'ProduccionController@store');

// Trasiego
Route::post('oxigeno/trasiego/search', 'TrasiegoController@search');
Route::post('oxigeno/trasiego/store', 'TrasiegoController@store');

// Ajuste
Route::post('oxigeno/contenedor/ajuste', 'ContenedorController@ajuste');

//Atenciones
Route::post('oxigeno/buscar/atenciones', 'AtencionController@buscarAtencionesOxigeno');
//Comprobantes de pago
Route::post('oxigeno/buscar/comprobante', 'ComprobanteController@buscarComprobante');

//Prescripciones
Route::post('oxigeno/prescripcion/store', 'PrescripcionController@Registrar');
Route::post('oxigeno/prescripcion/update', 'PrescripcionController@actualizar');
Route::post('oxigeno/prescripcion/cerrar', 'PrescripcionController@cerrar');
Route::post('oxigeno/prescripciones/index', 'PrescripcionController@index');
Route::post('oxigeno/prescripciones/detalles', 'PrescripcionController@detallesPrescripcion');
Route::post('oxigeno/prescripciones/lote/cerrar', 'PrescripcionController@cerrarLote');
Route::post('oxigeno/flujo-consumo-select', 'PrescripcionController@flujoConsumoSelect');

//Prescriptores
Route::post('oxigeno/prescriptores-select', 'PrescripcionController@prescriptoresSelect');
//Personal
Route::post('oxigeno/personal-select', 'PrescripcionController@listarAllSelect');

//movimiento contenedores
Route::post('oxigeno/movimiento-contenedor', 'MovimientoContenedorController@index');
Route::post('oxigeno/movimiento-contenedor/movimiento-form-filters', 'MovimientoContenedorController@movimientoFormFilters');
Route::post('oxigeno/movimiento-contenedor/contenedor/servicio-actual', 'MovimientoContenedorController@servicioAlctualContenedor');
Route::post('oxigeno/movimiento-contenedor/store', 'MovimientoContenedorController@store');
Route::post('oxigeno/movimiento-contenedor/recepcionar', 'MovimientoContenedorController@recepcionar');
