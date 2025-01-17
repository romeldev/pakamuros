<?php

namespace Modules\Refcon\Models\Maestro;

class TipoDx extends _ModelMaestroRefcon {

    protected $table = 'RefTiposDx';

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