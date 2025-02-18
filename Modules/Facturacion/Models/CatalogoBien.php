<?php

namespace Modules\Facturacion\Models;

use App\Models\ModelSIGH;
use App\SIGH\Models\Facturacion\PuntoCargaBienInsumo;

class CatalogoBien extends ModelSIGH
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
        'CodigoSiga',
        'Estado'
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
        'Estado'           => 'boolean',
    ];

    public $appends = [
        'Codigo',
        'Denominacion',
        'Concentracion',
        'Presentacion',
    ];

    public static function tiposProducto()
    {
        return [
            ['value' => self::TIPO_MEDICAMENTO, 'text' => 'MEDICAMENTO'],
            ['value' => self::TIPO_INSUMO, 'text' => 'INSUMO'],
        ];
    }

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
        return $this->hasMany(CatalogoBienHosp::class, 'IdProducto', 'IdProducto');
    }

    public function tiposFinanciamiento()
    {
        return $this->belongsToMany(TipoFinanciamiento::class, 'FactCatalogoBienesInsumosHosp', 'IdProducto', 'IdTipoFinanciamiento');
    }

    public function puntoCargaBienInsumo()
    {
        return $this->belongsTo(PuntoCargaBienInsumo::class, 'IdSubGrupoFarmacologico', 'IdSubGrupoFarmacologico');
    }
  
    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->IdProducto,
                'text'  => $item->Nombre
            ];
        });
    }
}
