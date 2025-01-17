<?php

namespace Modules\Refcon\Models\Maestro;

class Documento extends _ModelMaestroRefcon {

    protected $table = 'RefDocumentos';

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

