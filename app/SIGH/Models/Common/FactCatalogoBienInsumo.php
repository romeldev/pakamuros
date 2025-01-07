<?php

namespace App\SIGH\Models\Common;

use App\Models\Farmacia\FactCatalogoBienesInsumos;
use App\Models\ModelSIGH;
use App\SIGH\Models\Facturacion\CatalogoBienInsumoHosp;
use Modules\Common\Models\FactCatalogoBienesInsumosHosp;
use Modules\Common\Models\FacturacionCatalogoPaquetes;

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

    public function productoBienesInsumosHosp()
    {
        return $this->belongsTo(CatalogoBienInsumoHosp::class);
    }
}
