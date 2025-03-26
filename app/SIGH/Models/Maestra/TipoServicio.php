<?php

namespace App\SIGH\Models\Maestra;

use App\Models\ModelSIGH;

class TipoServicio extends ModelSIGH {

    protected $table = 'TiposServicio';

    protected $primaryKey = 'IdTipoServicio';

    protected $fillable = [
        'Descripcion',
        'Abreviatura',
        'Color',
    ];

    const CONSULTORIOS_EXTERNA = 1;

    const CONSULTORIOS_EMERGENCIA = 2;

    const CONSULTA_EXTERNA = 1;
    const EMERGENCIA = 2;
    const HOSPITALIZACION = 3;
    const EMERGENCIA_OBS = 4;
    const TELESALUD = 9;

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->IdTipoServicio,
                'text'  => $item->Descripcion
            ];
        });
    }
}
