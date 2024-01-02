<?php

namespace Modules\Facturacion\Models;

use App\Models\ModelSIGH;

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
    ];

    protected $casts = [
        'IdTipoFinanciamiento' => 'integer',
        'idTipoConceptoFarmacia' => 'integer',
        'UtilizadoEn' => 'integer',
        'idAreaTramitaSeguros' => 'integer',
        'EsUsadoEnCaja' => 'integer',
        'idTipoFinanciador' => 'integer',
        'esActivo' => 'integer',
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

    public function tipoFinanciamiento()
    {
        return $this->belongsTo(TipoFinanciamiento::class, 'IdTipoFinanciamiento', 'IdTipoFinanciamiento');
    }

    public function tarifas()
    {
        return $this->hasMany(Tarifa::class, 'idFuenteFinanciamiento', 'IdFuenteFinanciamiento');
    }
}
