<?php

namespace App\SIGH\SIGHModels\Emergencia;

use App\Models\ModelSIGH;

class UbicacionLesionado extends ModelSIGH {

    protected $table = 'EmergenciaUbicacionLesionado';

    protected $primaryKey = 'IdUbicacionLesionado';

    protected $fillable = [
        'Descripcion',
    ];

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->IdUbicacionLesionado,
                'text'  => $item->Descripcion
            ];
        });
    }
}
