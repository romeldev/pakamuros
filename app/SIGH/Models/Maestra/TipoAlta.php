<?php

namespace App\SIGH\Models\Maestra;

use App\Models\ModelSIGH;

class TipoAlta extends ModelSIGH {

    protected $table = 'TiposAlta';

    protected $primaryKey = 'IdTipoAlta';

    protected $fillable = [
        'Descripcion',
    ];

    const TRASLADO_OBS_EMERGENCIA = 5;
    const TRASLADO_HOPITALIZACION = 6;

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->IdTipoAlta,
                'text'  => $item->Descripcion,
                'text2'  => $item->IdTipoAlta.' = '.$item->Descripcion,
            ];
        });
    }
}
