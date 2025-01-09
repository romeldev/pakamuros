<?php

namespace Modules\Refcon\Models\Maestro;

class Unidad extends _ModelMaestroRefcon {

    protected $table = 'RefUnidades';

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

