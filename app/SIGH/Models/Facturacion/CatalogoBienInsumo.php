<?php

namespace App\SIGH\Models\Facturacion;

use App\Models\ModelSIGH;
use App\SIGH\Models\Farmacia\Saldo;
use Modules\Farmacia\Models\SaldoDetallado;
use Modules\Farmacia\Models\TipoSalidaBienInsumo;
use Modules\Facturacion\Models\TipoFinanciamiento;
use App\SIGH\Models\Facturacion\PuntoCargaBienInsumo;
use App\SIGH\Models\Facturacion\CatalogoBienInsumoHosp;
use Illuminate\Support\Facades\DB;
use Modules\Farmacia\Models\FarmMovimientoDetalle;
use Modules\Farmacia\Models\SaldoCalcView;

class CatalogoBienInsumo extends ModelSIGH
{
    protected $table = 'SIGH.dbo.FactCatalogoBienesInsumos';

    protected $primaryKey = 'IdProducto';

    const TIPO_MEDICAMENTO = '0';

    const TIPO_INSUMO = '1';

    const PRECIO_COMPRA = 1;
    const PRECIO_DISTRIBUCION = 2;
    const PRECIO_VENTA_CONTADO = 3;
    const PRECIO_DONACION = 4;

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
        'Estado',
        'EsControlado',
        // 'esPaquete',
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
        'Petitorio'                 => 'boolean',
        'Estado'                    => 'boolean',
        'EsControlado'              => 'boolean',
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
        if ($this->TipoProducto == self::TIPO_MEDICAMENTO) {
            return 'MEDICAMENTO';
        } else if ($this->TipoProducto == self::TIPO_INSUMO) {
            return 'INSUMO';
        } else {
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

    public function scopeWhereCodigoFmt($query, $codigo)
    {
        $value = trim($codigo);
        if (esEntero($codigo)) {
            $value = (int) $codigo;
            return $query->whereRaw("NOT Codigo LIKE '%[^0-9]%'")
                ->where(DB::raw("TRY_CAST(Codigo AS BIGINT)"), $value);
        } else {
            return $query->where(DB::raw("RTRIM(LTRIM(Codigo))"), $value)
                ->whereNotNull('Codigo');
        }
    }

    public function precios()
    {
        return $this->hasMany(CatalogoBienInsumoHosp::class, 'IdProducto', 'IdProducto');
    }
    public function preciosU()
    {
        return $this->hasMany(CatalogoBienInsumoHosp::class, 'IdProducto', 'IdProducto');
    }

    public function tiposFinanciamiento()
    {
        return $this->belongsToMany(TipoFinanciamiento::class, 'FactCatalogoBienesInsumosHosp', 'IdProducto', 'IdTipoFinanciamiento')
            // ->using(CatalogoBienInsumoHosp::class)
            // ->withPivot([
            //     'PrecioUnitario',
            //     'Activo',
            // ])
        ;
    }

    public function saldos()
    {
        return $this->hasMany(Saldo::class, 'idProducto', 'IdProducto');
    }
    public function saldosCalc()
    {
        return $this->hasMany(SaldoCalcView::class, 'idProducto', 'IdProducto');
    }
    public function saldosDetallados()
    {
        return $this->hasMany(SaldoDetallado::class, 'idProducto', 'IdProducto');
    }

    public function preciosActivos()
    {
        return $this->precios()->where('Activo', true);
    }

    public function puntoCargaBienInsumo()
    {
        return $this->belongsTo(PuntoCargaBienInsumo::class, 'IdSubGrupoFarmacologico', 'IdSubGrupoFarmacologico');
    }

    public function tipoSalida()
    {
        return $this->belongsTo(TipoSalidaBienInsumo::class, 'idTipoSalidaBienInsumo', 'idTipoSalidaBienInsumo')->withDefault();
    }

    public function movDetail()
    {
        return $this->hasOne(FarmMovimientoDetalle::class, 'idProducto', 'IdProducto');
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

    public function scopeReceta($query, $IdTipoFinanciamiento = 2, $IdFarmacia = -1)
    {
        // $query->whereHas('precios', function($query) use ($IdTipoFinanciamiento){
        //     return $query->where('Activo', true)
        //         ->where('IdTipoFinanciamiento', $IdTipoFinanciamiento);
        // });

        $query->with(['precios' => function ($query) use ($IdTipoFinanciamiento) {
            return $query->where('Activo', true)
                ->where('IdTipoFinanciamiento', $IdTipoFinanciamiento);
        }]);

        if ($IdFarmacia == -1) { // TODOS LOS ITEMS


        } else if ($IdFarmacia == 0) { // TODOS LOS ITEMS CON SALDO MAYOR A CERO
            $query->whereHas('saldos', function ($query) {
                return $query->where('cantidad', '>', 0)->whereHas('almacen', function ($query) {
                    return $query->where([
                        'idTipoLocales' => 'F',
                    ]);
                });
            });

            $query->with(['saldos' => function ($query) {
                return $query->where('cantidad', '>', 0)->whereHas('almacen', function ($query) {
                    return $query->where([
                        'idTipoLocales' => 'F',
                    ]);
                })->with('almacen');
            }]);
        } else {
            $query->whereHas('saldos', function ($query) use ($IdFarmacia) {
                return $query->where('cantidad', '>', 0)->whereHas('almacen', function ($query) use ($IdFarmacia) {
                    return $query->where([
                        'idTipoLocales' => 'F',
                        'idAlmacen' => $IdFarmacia,
                    ]);
                });
            });

            $query->with(['saldos' => function ($query) use ($IdFarmacia) {
                return $query->where('cantidad', '>', 0)->whereHas('almacen', function ($query) use ($IdFarmacia) {
                    return $query->where([
                        'idTipoLocales' => 'F',
                        'idAlmacen' => $IdFarmacia,
                    ]);
                })->with('almacen');
            }]);
        }

        return $query;
    }

    public function deleteData()
    {
        $this->tiposFinanciamiento()->detach();
        $this->delete();
        return true;
    }

    public function saveData($request)
    {
        $this->Codigo = $request->Codigo;
        $this->CodigoSiga = $request->CodigoSiga;
        $this->Nombre = $request->Nombre;
        $this->NombreComercial = $request->NombreComercial;
        $this->IdGrupoFarmacologico = $request->IdGrupoFarmacologico;
        $this->IdSubGrupoFarmacologico = $request->IdSubGrupoFarmacologico;
        $this->IdPartida = $request->IdPartida;
        $this->IdCentroCosto = $request->IdCentroCosto;
        $this->PrecioCompra = $request->PrecioCompra;
        $this->PrecioDistribucion = $request->PrecioDistribucion;
        $this->PrecioDonacion = $request->PrecioDonacion;
        $this->PrecioUltCompra = $request->PrecioUltCompra;
        $this->idTipoSalidaBienInsumo = $request->IdTipoSalidaBienInsumo;
        $this->StockMinimo = $request->StockMinimo;
        $this->TipoProducto = $request->TipoProducto;
        $this->Denominacion = $request->Denominacion;
        $this->Concentracion = $request->Concentracion;
        $this->Presentacion = $request->Presentacion;
        $this->FormaFarmaceutica = $request->FormaFarmaceutica;
        $this->MaterialEnvase = $request->MaterialEnvase;
        $this->PresentacionEnvase = $request->PresentacionEnvase;
        $this->Fabricante = $request->Fabricante;
        $this->IdPaisOrigen = $request->IdPaisOrigen;
        $this->Petitorio = $request->Petitorio;
        $this->TipoProductoSismed = $request->TipoProductoSismed;
        $this->EsControlado = $request->EsControlado;
        // $this->esPaquete = $request->esPaquete;
        $this->save();

        $this->savePrecios($request->Precios);
        // dd('CatalogoBienInsumo', $this->load('Precios')->toArray());
        return $this;
    }

    public function savePrecios($data)
    {
        $data = collect($data)->filter(function ($row) {
            $precio = trim($row['PrecioUnitario']);
            return $precio != '';
        });

        $data = $data->mapWithKeys(function ($row) {
            return [
                $row['IdTipoFinanciamiento'] => [
                    'PrecioUnitario' => $row['PrecioUnitario'],
                    'Activo' => true,
                ]
            ];
        })->toArray();
        $x = $this->tiposFinanciamiento()->sync($data);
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
