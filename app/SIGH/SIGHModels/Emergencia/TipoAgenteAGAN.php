<?php

namespace App\SIGH\SIGHModels\Emergencia;

use App\Models\ModelSIGH;

class TipoAgenteAGAN extends ModelSIGH {

    protected $table = 'EmergenciaTipoAgenteAGAN';

    protected $primaryKey = 'IdTipoAgenteAGAN';

    protected $fillable = [
        'Descripcion',
    ];

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->IdTipoAgenteAGAN,
                'text'  => $item->Descripcion
            ];
        });
    }
}
