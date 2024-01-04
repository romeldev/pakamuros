<?php

namespace App\SIGH\Models\Maestra;

use App\Models\ModelSIGH;

class TipoProductoSismed extends ModelSIGH {

    protected $table = 'farmTipoProductosSismed';

    protected $primaryKey = 'TipoProductoSismed';

    protected $keyType = 'string';

    public $incrementing = false;

    protected $fillable = [
        'Descripcion',
    ];

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->TipoProductoSismed,
                'text'  => $item->Descripcion
            ];
        });
    }
}
