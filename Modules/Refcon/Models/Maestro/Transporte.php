<?php

namespace Modules\Refcon\Models\Maestro;

class Transporte extends _ModelMaestroRefcon {

    protected $table = 'RefTransportes';

    protected $fillable = [
        'Descripcion',
    ];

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

