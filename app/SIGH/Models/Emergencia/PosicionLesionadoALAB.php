<?php

namespace App\SIGH\SIGHModels\Emergencia;

use App\Models\ModelSIGH;

class PosicionLesionadoALAB extends ModelSIGH {

    protected $table = 'EmergenciaPosicionLesionadoALAB';

    protected $primaryKey = 'IdPosicionLesionadoALAB';

    protected $fillable = [
        'Descripcion',
    ];

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->IdPosicionLesionadoALAB,
                'text'  => $item->Descripcion
            ];
        });
    }
}
