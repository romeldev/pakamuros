<?php

Route::group(['prefix' => 'almacen'], function () {
    Route::get('prueba', 'CatalogoSIGAController@index');

    Route::group(['prefix' => 'siga', 'middleware' => 'auth'], function () {
        Route::get('grupos', 'CatalogoSIGAController@grupos');
        Route::get('clases/{grupo_bien}', 'CatalogoSIGAController@clases');
        Route::get('familias/{grupo_bien}/{clase_bien}', 'CatalogoSIGAController@familias');
        Route::get('items/records', 'CatalogoSIGAController@records');
        Route::get('items/buscar/{grupo}/{clase}/{familia}', 'CatalogoSIGAController@items');
        Route::get('item/buscar/{grupo}/{clase}/{familia}/{item}', 'CatalogoSIGAController@buscarItem');

        Route::get('centro-costo/search-by-year', 'PecosaController@centroCostoByYear');
    });

    Route::group(['prefix' => 'responsable', 'middleware' => 'auth'], function () {
        Route::post('index', 'ResponsableAlmacenController@index');
        Route::post('list-select', 'ResponsableAlmacenController@listSelect');
    });

    Route::group(['prefix' => 'centro-costo', 'middleware' => 'auth'], function () {
        Route::post('list-select', 'CentroCostoController@listSelect');
        Route::post('store', 'CentroCostoController@store');
        Route::get('select-all', 'CentroCostoController@selectAll');
    });

    Route::group(['prefix' => 'pecosa', 'middleware' => 'auth'], function () {
        Route::get('search/{ano_eje}/{pecosa}/{centro_costo}', 'PecosaController@search');
    });

    Route::group(['prefix' => 'almacen', 'middleware' => 'auth'], function () {
        Route::post('records', 'AlmacenController@records');
        Route::post('form-alm', 'AlmacenController@formMeans');
        Route::post('store', 'AlmacenController@store');
        Route::post('update', 'AlmacenController@update');
    });

    Route::group(['prefix' => 'inventarios', 'middleware' => 'auth'], function () {
        Route::get('filter', 'InventarioController@filter');
        Route::get('select-all', 'InventarioController@selectAll');
        Route::get('form-inv', 'InventarioController@formInvMeans');
        Route::get('records', 'InventarioController@records');
        Route::post('store', 'InventarioController@store');
        Route::post('update', 'InventarioController@update');
    });

    Route::group(['prefix' => 'inventario', 'middleware' => 'auth'], function () {

        Route::group(['prefix' => 'cabecera'], function () {
            Route::get('filter', 'InventarioCabeceraController@filter');
            Route::get('form-bien', 'InventarioCabeceraController@formBienMeans');
            Route::get('records', 'InventarioCabeceraController@records');
            Route::get('detalle', 'InventarioCabeceraController@detalle');
        });

        Route::group(['prefix' => 'ingresos'], function () {
            Route::get('filter', 'IngresosController@filter');
            Route::get('form-bien', 'IngresosController@formBienMeans');
            Route::get('records', 'IngresosController@records');
            Route::delete('{ingreso}', 'IngresosController@destroy');
            Route::get('detalle', 'IngresosController@detalle');
            Route::post('detalle/store', 'IngresosController@store');
            Route::post('detalle/update', 'IngresosController@update');
            Route::post('detalle/nullify', 'IngresosController@nullify');
        });

        Route::group(['prefix' => 'productos'], function () {

            Route::group(['prefix' => 'ingresos'], function () {
                Route::get('filter', 'ProductoIngresadoController@filter');
                Route::get('records', 'ProductoIngresadoController@records');
                Route::get('detalles/records', 'ProductoIngresadoController@detalles');

                Route::group(['prefix' => 'detalles'], function () {
                    Route::get('filter', 'ProdIngrDetallController@filter');
                    Route::get('records', 'ProdIngrDetallController@records');
                });
            });
        });
    });


    Route::group(['prefix' => 'solicitudes', 'middleware' => 'auth'], function () {
        Route::get('filter', 'SolicitudController@filter');
        Route::get('form-sol', 'SolicitudController@formSolMeans');
        Route::get('records', 'SolicitudController@records');
        Route::get('search', 'SolicitudController@search');
        Route::post('store', 'SolicitudController@store');
        Route::post('update', 'SolicitudController@update');
        Route::post('nullify', 'SolicitudController@nullify');
        Route::post('respuesta/store', 'SolicitudController@respuestaStore');
        Route::post('respuesta/update', 'SolicitudController@respuestaUpdate');
        Route::get('detalle', 'SolicitudController@detalle');
    });
    Route::group(['prefix' => 'movimientos', 'middleware' => 'auth'], function () {
        Route::get('filter', 'MovimientoController@filter');
        Route::get('form-means', 'MovimientoController@formMeans');
        Route::get('records', 'MovimientoController@records');
        Route::post('store', 'MovimientoController@store');
        Route::post('nullify', 'MovimientoController@nullify');
        Route::get('detalle/{movimiento}', 'MovimientoController@detalle');
    });
    Route::group(['prefix' => 'saldos', 'middleware' => 'auth'], function () {
        Route::get('filter', 'SaldoController@filter');
        Route::get('form-bien', 'SaldoController@formBienMeans');
        Route::get('records', 'SaldoController@records');
        Route::get('search/records', 'SaldoController@saldoSearchRecords');
    });
});
