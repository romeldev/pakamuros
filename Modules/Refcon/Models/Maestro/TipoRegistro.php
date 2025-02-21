<?php

namespace Modules\Refcon\Models\Maestro;

class TipoRegistro extends _ModelMaestroRefcon {

    protected $table = 'RefTiposRegistro';

    protected $fillable = [
        'Descripcion',
    ];

    const SIHCE_EXTERNOS = '4';

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->Codigo,
                'text'  => $item->Descripcion
            ];
        });
    }
}

