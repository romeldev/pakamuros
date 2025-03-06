<?php

namespace Modules\His\Models;

use App\Models\ModelBase;

class HisEstado extends ModelBase
{
    protected $table = 'HisEstados';
    protected $primaryKey   = "Id";
    public $timestamps      = false;

    protected $fillable = [
        "Descripcion",
        "Color",
    ];

    public $casts = [
    ];

    const ENVIADO = 3;
    const ABIERTO = 1;
    const CERRADO = 2;
    const OBSERVADO = 2;

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->Id,
                'text'  => $item->Descripcion,
                'color' => $item->Color
            ];
        });
    }

}
