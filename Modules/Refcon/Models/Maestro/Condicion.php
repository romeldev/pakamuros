<?php

namespace Modules\Refcon\Models\Maestro;

class Condicion extends _ModelMaestroRefcon {

    protected $table = 'RefCondiciones';

    protected $fillable = [
        'Descripcion',
        'Tipo',
    ];

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->Codigo,
                'text'  => $item->Descripcion,
                'Tipo'  => $item->Tipo,
            ];
        });
    }
}

