<?php

namespace App\SIGH\Models\Facturacion;

use App\Models\ModelSIGH;
use App\SIGH\Models\Farmacia\Saldo;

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
        'esPaquete',
    ];

    protected $casts = [
        'IdGrupoFarmacologico',
        'IdSubGrupoFarmacologico',
        'IdPartida',
        'IdCentroCosto',
        'idTipoSalidaBienInsumo',
        'IdPaisOrigen',
    ];

    public function getCodigoAttribute()
    {
        return 'hola';
    }


    public function precios()
    {
        return $this->hasMany(CatalogoBienInsumoHosp::class, 'IdProducto', 'IdProducto');
    }

    public function saldos()
    {
        return $this->hasMany(Saldo::class, 'idProducto', 'IdProducto');
    }

    public function preciosActivos()
    {
        return $this->precios()->where('Activo', true);
    }

    public function saldosFarm()
    {
        return $this->saldos()->whereHas('almacen', function($query){
                return $query->where([
                    'idTipoSuministro' => '01',
                    'idEstado' => 1,
                    'idTipoLocales' => 'F',
                ]);
            })
        ;
    }
}
