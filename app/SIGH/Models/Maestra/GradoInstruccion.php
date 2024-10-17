<?php

namespace App\SIGH\Models\Maestra;

use App\Models\ModelSIGH;

class GradoInstruccion extends ModelSIGH {

    protected $table = 'TiposGradoInstruccion';

    protected $primaryKey = 'IdGradoInstruccion';

    protected $fillable = [
        'Descripcion',
        'sip2000',
        'CodigoDiabetes',
        'CodigoCentral',
    ];

    protected $casts = [
        'IdGradoInstruccion' => 'integer'
    ];

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->IdGradoInstruccion,
                'text'  => $item->Descripcion
            ];
        });
    }
}
