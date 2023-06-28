<?php

namespace Modules\SIS\Models;

use App\Models\ModelSIS;


class MServicio extends ModelSIS {
    protected $table = 'm_servicios';

    protected $primaryKey =  null;

    public $incrementing = false;

    protected $fillable = [
        'ser_IdServicio',
        'ser_CodSer',
        'ser_Descripcion',
        'ser_IdTipoServicio',
        'ser_Uci',
        'ser_Hosp',
        'ser_IdEstado',
    ];

    protected $casts = [
        'ser_IdTipoServicio' => 'integer',
    ];

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->ser_IdServicio,
                'text'  => $item->ser_IdServicio.' - '.$item->ser_Descripcion,
            ];
        });
    }
}
