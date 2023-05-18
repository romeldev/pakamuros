<?php

namespace Modules\SIS\Models;

use App\Models\ModelSIS;

class LugarAtencion extends ModelSIS {

    protected $table = 'a_lugaratencion';

    protected $primaryKey =  'lug_IdLugar';

    public $incrementing = false;

    CONST INTRAMURAL = 1;
    CONST EXTRAMURAL = 2;

    protected $fillable = [
        'lug_Descripcion',
        'lug_IdEstado',
    ];

    protected $casts = [
        'lug_IdLugar' => 'integer',
        'lug_IdEstado' => 'integer',
    ];

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->lug_IdLugar,
                'text'  => $item->lug_Descripcion,
            ];
        });
    }
}
