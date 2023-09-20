<?php

namespace App\SIGH\Models\Common;

use App\Models\ModelSIGH;

class TipoFinanciamiento extends ModelSIGH {

    protected $table = 'TiposFinanciamiento';

    protected $primaryKey = 'IdTipoFinanciamiento';

    CONST SIS = 2;

    protected $fillable = [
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
    ];

    protected $casts = [
        'esFuenteFinanciamiento' => 'boolean',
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
