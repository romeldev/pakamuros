<?php

namespace App\SIGH\Models\Common;

use App\Models\ModelSIGH;

class CondicionPaciente extends ModelSIGH {

    protected $table = 'TiposCondicionPaciente';

    protected $primaryKey = 'IdTipoCondicionPaciente';

    protected $fillable = [
        'Descripcion',
        'OrdenRegHis',
    ];

    protected $casts = [
        'OrdenRegHis' => 'integer',
    ];

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value'     => $item->IdTipoCondicionPaciente,
                'text'      => $item->Descripcion,
            ];
        });
    }
}
