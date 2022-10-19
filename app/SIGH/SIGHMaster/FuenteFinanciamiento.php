<?php

namespace App\SIGH\SIGHMaster;

use App\Models\ModelSIGH;

class FuenteFinanciamiento extends ModelSIGH {

    protected $table = 'FuentesFinanciamiento';

    protected $primaryKey = 'IdFuenteFinanciamiento';

    protected $fillable = [
        'Descripcion',
        'IdTipoFinanciamiento',
        'idTipoConceptoFarmacia',
        'UtilizadoEn',
        'CodigoFuenteFinanciamientoSEM',
        'idAreaTramitaSeguros',
        'EsUsadoEnCaja',
        'CodigoHIS',
        'idTipoFinanciador',
        'codigo',
        'esActivo',
    ];

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->IdFuenteFinanciamiento,
                'text'  => $item->Descripcion
            ];
        });
    }
}
