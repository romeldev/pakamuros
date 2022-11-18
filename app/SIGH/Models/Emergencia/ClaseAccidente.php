<?php

namespace App\SIGH\Models\Emergencia;

use App\Models\ModelSIGH;

class ClaseAccidente extends ModelSIGH {

    protected $table = 'EmergenciaClaseAccidente';

    protected $primaryKey = 'IdClaseAccidente';

    protected $fillable = [
        'Descripcion',
    ];

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->IdClaseAccidente,
                'text'  => $item->Descripcion
            ];
        });
    }
}
