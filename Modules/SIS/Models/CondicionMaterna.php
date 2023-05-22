<?php

namespace Modules\SIS\Models;

use App\Models\ModelSIS;

class CondicionMaterna extends ModelSIS {

    protected $table = 'a_condicionmaterna';

    protected $primaryKey =  'cdm_IdCondicion';

    public $incrementing = false;

    protected $fillable = [
        'cdm_Descripcion',
        'cdm_IdEstado',
    ];

    protected $casts = [
        'cdm_IdCondicion' => 'integer',
        'cdm_IdEstado' => 'integer',
    ];

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->cdm_IdCondicion,
                'text'  => $item->cdm_Descripcion,
            ];
        });
    }
}
