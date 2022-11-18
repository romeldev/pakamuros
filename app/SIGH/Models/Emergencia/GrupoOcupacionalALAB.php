<?php

namespace App\SIGH\Models\Emergencia;

use App\Models\ModelSIGH;

class GrupoOcupacionalALAB extends ModelSIGH {

    protected $table = 'EmergenciaGrupoOcupacionalALAB';

    protected $primaryKey = 'IdGrupoOcupacionalALAB';

    protected $fillable = [
        'Descripcion',
    ];

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->IdGrupoOcupacionalALAB,
                'text'  => $item->Descripcion
            ];
        });
    }
}
