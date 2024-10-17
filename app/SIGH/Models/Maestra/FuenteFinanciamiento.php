<?php

namespace App\SIGH\Models\Maestra;

use App\Models\ModelSIGH;
use App\SIGH\Models\Common\Tarifa;


class FuenteFinanciamiento extends ModelSIGH {

    protected $table = 'FuentesFinanciamiento';

    protected $primaryKey = 'IdFuenteFinanciamiento';

    const SIS = 3;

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

        // (new)
        'IdFinanciador', // pkcenter
    ];

    protected $casts = [
        'IdTipoFinanciamiento' => 'integer',
    ];

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->IdFuenteFinanciamiento,
                'text'  => $item->Descripcion,
                'tarifas' => $item->tarifas->map(function($tarifa) {
                    return [
                        'value' => $tarifa->idTipoFinanciamiento,
                        'text' => $tarifa->tipoFinanciamiento->Descripcion,
                    ];
                }),
            ];
        });
    }

    public function tarifas()
    {
        return $this->hasMany(Tarifa::class, 'idFuenteFinanciamiento', 'IdFuenteFinanciamiento');
    }

}
