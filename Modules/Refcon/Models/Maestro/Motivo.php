<?php

namespace Modules\Refcon\Models\Maestro;

class Motivo extends _ModelMaestroRefcon {

    protected $table = 'RefMotivos';

    protected $fillable = [
        'Descripcion',
    ];

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->Codigo,
                'text'  => $item->Descripcion,
            ];
        });
    }
}

