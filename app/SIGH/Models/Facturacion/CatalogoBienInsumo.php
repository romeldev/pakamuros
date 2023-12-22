<?php

namespace App\SIGH\Models\Facturacion;

use App\Models\ModelSIGH;
use App\SIGH\Models\Farmacia\Saldo;

class CatalogoBienInsumo extends ModelSIGH
{
    protected $table = 'FactCatalogoBienesInsumos';

    protected $primaryKey = 'IdProducto';

    const TIPO_MEDICAMENTO = '0';

    const TIPO_INSUMO = '1';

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
        'IdGrupoFarmacologico'      => 'integer',
        'IdSubGrupoFarmacologico'   => 'integer',
        'IdPartida'                 => 'integer',
        'IdCentroCosto'             => 'integer',
        'idTipoSalidaBienInsumo'    => 'integer',
        'IdPaisOrigen'              => 'integer',
        'StockMinimo'               => 'float',
        'PrecioCompra'              => 'float',
        'PrecioDistribucion'        => 'float',
        'PrecioDonacion'            => 'float',
        'PrecioUltCompra'           => 'float',
        'Petitorio'           => 'boolean',
    ];

    public $appends = [
        'Codigo',
        'Denominacion',
        'Concentracion',
        'Presentacion',
    ];

    public function getTipoProductoDescripcionAttribute()
    {
        if($this->TipoProducto == self::TIPO_MEDICAMENTO){
            return 'MEDICAMENTO';
        }else if($this->TipoProducto == self::TIPO_INSUMO){
            return 'INSUMO';
        }else{
            return 'DESCONOCIDO';
        }
    }

    public function getCodigoNombreAttribute()
    {
        return $this->attributes['Codigo'] . ' - ' . $this->attributes['Nombre'];
    }

    public function getDenominacionAttribute()
    {
        return trim($this->attributes['Denominacion']);
    }

    public function getConcentracionAttribute()
    {
        return trim($this->attributes['Concentracion']);
    }

    public function getPresentacionAttribute()
    {
        return trim($this->attributes['Presentacion']);
    }

    public function getCodigoAttribute()
    {
        return trim($this->attributes['Codigo']);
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
        return $this->saldos()->whereHas('almacen', function ($query) {
            return $query->where([
                'idTipoSuministro' => '01',
                'idEstado' => 1,
                'idTipoLocales' => 'F',
            ]);
        });
    }

    public function scopeReceta($query, $IdTipoFinanciamiento=2, $IdFarmacia=-1)
    {
        // $query->whereHas('precios', function($query) use ($IdTipoFinanciamiento){
        //     return $query->where('Activo', true)
        //         ->where('IdTipoFinanciamiento', $IdTipoFinanciamiento);
        // });

        $query->with(['precios' => function($query) use ($IdTipoFinanciamiento){
            return $query->where('Activo', true)
                ->where('IdTipoFinanciamiento', $IdTipoFinanciamiento);
        }]);

        if($IdFarmacia==-1){ // TODOS LOS ITEMS


        }else if($IdFarmacia==0){ // TODOS LOS ITEMS CON SALDO MAYOR A CERO
            $query->whereHas('saldos', function($query) {
                return $query->where('cantidad', '>', 0)->whereHas('almacen', function($query){
                    return $query->where([
                        'idTipoLocales' => 'F',
                    ]);
                });
            });

            $query->with(['saldos' => function($query) {
                return $query->where('cantidad', '>', 0)->whereHas('almacen', function($query){
                    return $query->where([
                        'idTipoLocales' => 'F',
                    ]);
                })->with('almacen');
            }]);

        }else{
            $query->whereHas('saldos', function($query) use($IdFarmacia) {
                return $query->where('cantidad', '>', 0)->whereHas('almacen', function($query) use($IdFarmacia) {
                    return $query->where([
                        'idTipoLocales' => 'F',
                        'idAlmacen' => $IdFarmacia,
                    ]);
                });
            });

            $query->with(['saldos' => function($query) use($IdFarmacia) {
                return $query->where('cantidad', '>', 0)->whereHas('almacen', function($query) use($IdFarmacia) {
                    return $query->where([
                        'idTipoLocales' => 'F',
                        'idAlmacen' => $IdFarmacia,
                    ]);
                })->with('almacen');
            }]);
        }

        return $query;
    }
}
