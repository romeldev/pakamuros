<?php

namespace App\SIGH\Models\Maestra;

use App\Models\ModelSIGH;

class TipoProgramacion extends ModelSIGH {

    protected $table = 'TiposProgramacion';

    protected $primaryKey = 'IdTipoProgramacion';

    protected $fillable = [
        'Descripcion',
    ];

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->IdTipoProgramacion,
                'text'  => $item->Descripcion,
            ];
        });
    }
}
