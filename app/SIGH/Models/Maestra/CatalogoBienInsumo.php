<?php

namespace App\SIGH\SIGHModels\Maestra;

use App\Models\ModelSIGH;

class CatalogoBienInsumo extends ModelSIGH {

    protected $table = 'FactCatalogoBienesInsumos';

    protected $primaryKey = 'IdProducto';

    protected $fillable = [
        'Codigo',
        'Nombre',
        'NombreComercial',
        'IdGrupoFarmacologico',
        'IdSubGrupoFarmacologico',
        'IdPartida',
        'IdCentroCosto',
        'PrecioCompra',
        'PrecioDistribucion',
        'PrecioDonacion',
        'PrecioUltCompra',
        'idTipoSalidaBienInsumo',
        'StockMinimo',
        'TipoProducto',
        'Denominacion',
        'Concentracion',
        'Presentacion',
        'FormaFarmaceutica',
        'MaterialEnvase',
        'PresentacionEnvase',
        'Fabricante',
        'IdPaisOrigen',
        'Petitorio',
        'TipoProductoSismed',
        'CodigoSiga',
    ];

}
