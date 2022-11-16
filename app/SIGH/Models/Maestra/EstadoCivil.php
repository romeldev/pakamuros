<?php

namespace App\SIGH\SIGHModels\Maestra;

use App\Models\ModelSIGH;

class EstadoCivil extends ModelSIGH {

    protected $table = 'TiposEstadoCivil';

    protected $primaryKey = 'IdEstadoCivil';

    protected $fillable = [
        'Descripcion',
        'lolcli',
        'sip2000',
    ];

    protected $casts = [
        'IdEstadoCivil' => 'integer'
    ];

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->IdEstadoCivil,
                'text'  => $item->Descripcion
            ];
        });
    }
}
