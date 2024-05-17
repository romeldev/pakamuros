<?php

namespace App\SIGH\Models\Maestra;

use App\Models\ModelSIGH;

class DocIdentidad extends ModelSIGH {

    protected $table = 'TiposDocIdentidad';

    protected $primaryKey = 'IdDocIdentidad';

    const DNI = 1;

    protected $fillable = [
        'Descripcion',
        'CodigoSUNASA',
        'CodigoHIS',
        'CodigoSIS',
        'CodigoRefcon',
    ];

    protected $casts = [
        'IdDocIdentidad' => 'integer',
        'CodigoSIS' => 'integer',
        'CodigoRefcon' => 'integer',
    ];

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->IdDocIdentidad,
                'text'  => $item->Descripcion
            ];
        });
    }
}
