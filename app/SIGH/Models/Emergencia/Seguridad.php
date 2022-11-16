<?php

namespace App\SIGH\SIGHModels\Emergencia;

use App\Models\ModelSIGH;

class Seguridad extends ModelSIGH {

    protected $table = 'EmergenciaSeguridad';

    protected $primaryKey = 'IdSeguridad';

    protected $fillable = [
        'Descripcion',
    ];

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->IdSeguridad,
                'text'  => $item->Descripcion
            ];
        });
    }
}
