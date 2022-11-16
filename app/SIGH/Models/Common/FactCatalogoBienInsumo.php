<?php

namespace App\SIGH\SIGHModels\Common;

use App\Models\ModelSIGH;

class FactCatalogoBienInsumo extends ModelSIGH {

    protected $table = 'FactCatalogoBienesInsumos';
    protected $primaryKey = 'IdProducto';

    protected $fillable = [
        'IdProducto',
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
        'esPaquete',
    ];
}
