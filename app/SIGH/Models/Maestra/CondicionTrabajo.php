<?php

namespace App\SIGH\Models\Maestra;

use App\Models\ModelSIGH;

class CondicionTrabajo extends ModelSIGH {

    protected $table = 'TiposCondicionTrabajo';

    protected $primaryKey = 'IdCondicionTrabajo';

    protected $fillable = ['Descripcion', 'IdCondicionHis', 'Estado'];

    protected $casts = [
        'Estado' => 'boolean',
        'IdCondicionHis' => 'integer'
    ];

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->IdCondicionTrabajo,
                'text'  => $item->Descripcion
            ];
        });
    }
}
