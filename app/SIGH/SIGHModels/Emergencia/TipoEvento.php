<?php

namespace App\SIGH\SIGHModels\Emergencia;

use App\Models\ModelSIGH;

class TipoEvento extends ModelSIGH {

    protected $table = 'EmergenciaTipoEvento';

    protected $primaryKey = 'IdTipoEvento';

    protected $fillable = [
        'Descripcion',
    ];

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->IdTipoEvento,
                'text'  => $item->Descripcion
            ];
        });
    }
}
