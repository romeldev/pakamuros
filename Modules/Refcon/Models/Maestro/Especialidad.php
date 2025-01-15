<?php

namespace Modules\Refcon\Models\Maestro;

class Especialidad extends _ModelMaestroRefcon {

    protected $table = 'RefEspecialidades';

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

