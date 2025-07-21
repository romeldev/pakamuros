<?php

namespace App\SIGH\Models\Common;

use App\Models\ModelSIGH;

class TipoFinanciamiento extends ModelSIGH {

    protected $table = 'TiposFinanciamiento';

    protected $primaryKey = 'IdTipoFinanciamiento';

    CONST SIS = 2;
    protected $fillable = [
        'IdTipoFinanciamiento',
        'Descripcion',
        'esOficina',
        'esSalida',
        'SeIngresPrecios',
        'EsFarmacia',
        'idCajaTiposComprobante',
        'tipoVenta',
        'SeImprimeComprobante',
        'esFuenteFinanciamiento',
        'GeneraPago',
        'idTipoConcepto',
        'PorcPrecio',
        'CodigoIafas',
    ];

    protected $casts = [
        'IdTipoFinanciamiento'      => 'integer',
        'esOficina'                 => 'boolean',
        'esSalida'                  => 'boolean',
        'SeIngresPrecios'           => 'boolean',
        'EsFarmacia'                => 'boolean',
        'idCajaTiposComprobante'    => 'integer',
        'SeImprimeComprobante'      => 'boolean',
        'esFuenteFinanciamiento'    => 'boolean',
        'GeneraPago'                => 'integer',
        'idTipoConcepto'            => 'integer',
        'activo'                    => 'boolean',
        'CodigoIafas'               => 'string',
    ];

    public function getGeneraReciboPagoAttribute()
    {
        return $this->GeneraPago==1;
    }

    public function tarifas()
    {
        return $this->hasMany(Tarifa::class, 'idTipoFinanciamiento', 'IdTipoFinanciamiento');
    }

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->IdTipoFinanciamiento,
                'text'  => $item->Descripcion
            ];
        });
    }

}
