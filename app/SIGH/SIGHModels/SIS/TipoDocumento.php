<?php

namespace App\SIGH\SIGHModels\SIS;

use App\Models\ModelSIS;

class TipoDocumento extends ModelSIS {

    protected $table = 'a_tipoDocumento';

    protected $primaryKey = 'ide_IdTipoDocumento';

    protected $fillable = [
        'ide_Descripcion',
        'ide_Longitud',
        'ide_CUI',
        'ide_NoTiene',
        'ide_IdEstado',
    ];

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->ide_IdTipoDocumento,
                'text'  => $item->ide_Descripcion
            ];
        });
    }
}