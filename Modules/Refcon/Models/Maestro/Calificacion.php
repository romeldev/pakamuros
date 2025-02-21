<?php

namespace Modules\Refcon\Models\Maestro;

class Calificacion extends _ModelMaestroRefcon {

    protected $table = 'RefCalificaciones';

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

