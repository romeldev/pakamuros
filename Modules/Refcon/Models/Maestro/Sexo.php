<?php

namespace Modules\Refcon\Models\Maestro;

class Sexo extends _ModelMaestroRefcon {

    protected $table = 'RefSexos';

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

