<?php

namespace App\SIGH\SIGHModels\Emergencia;

use App\Models\ModelSIGH;

class LugarEvento extends ModelSIGH {

    protected $table = 'EmergenciaLugarEvento';

    protected $primaryKey = 'IdLugarEvento';

    protected $fillable = [
        'Descripcion',
    ];

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->IdLugarEvento,
                'text'  => $item->Descripcion
            ];
        });
    }
}
