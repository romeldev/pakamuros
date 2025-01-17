<?php

namespace Modules\Refcon\Models\Maestro;

class Upss extends _ModelMaestroRefcon {

    protected $table = 'RefUpss';

    protected $fillable = [
        'Descripcion',
        'Hosp',
        'Proc',
    ];

    protected $casts = [
        'Hosp' => 'boolean',
        'Proc' => 'boolean',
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

