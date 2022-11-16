<?php

namespace App\SIGH\SIGHModels\Emergencia;

use App\Models\ModelSIGH;

class RelacionAgresorVictima extends ModelSIGH {

    protected $table = 'EmergenciaRelacionAgresorVictima';

    protected $primaryKey = 'IdRelacionAgresorVictima';

    protected $fillable = [
        'Descripcion',
    ];

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->IdRelacionAgresorVictima,
                'text'  => $item->Descripcion
            ];
        });
    }
}
