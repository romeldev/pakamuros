<?php

namespace App\SIGH\Models\Maestra;

use App\Models\Farmacia\FarmTipoConcepto;
use App\Models\ModelSIGH;
use App\SIGH\Models\Common\Tarifa;
use App\SIGH\Models\Common\TipoFinanciador;

class FuenteFinanciamiento extends ModelSIGH {

    protected $table = 'FuentesFinanciamiento';

    protected $primaryKey = 'IdFuenteFinanciamiento';

    const SIS = 3;
    const UTILIZADOEN = [
        ['value'    => 1,   'text'=>'CONSULTORIO EXTERNOS'],
        ['value'    => 2,   'text'=> 'Hospitalización/Emergencia'],
        ['value'    => 3,   'text'=> 'Ambos'],
    ];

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

    public function tipoFinanciador(){
        return $this->belongsTo(TipoFinanciador::class, 'idTipoFinanciador','idTipoFinanciador');
    }

    public function tipoConceptoFarmacia(){
        return $this->belongsTo(FarmTipoConcepto::class, 'idTipoConceptoFarmacia', 'idTipoConcepto');
    }

    public function areaTramitaSeguros(){
        return $this->belongsTo(AreaTramitaSeguro::class, 'idAreaTramitaSeguros', 'idAreaTramitaSeguros'); //todas
    }
}
