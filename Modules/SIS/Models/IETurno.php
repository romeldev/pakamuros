<?php

namespace Modules\SIS\Models;

use App\Models\ModelSIS;

class IETurno extends ModelSIS {

    protected $table = 'm_IIEE_Turno';

    protected $primaryKey =  'IdTurno';

    public $incrementing = false;

    protected $fillable = [
        'Turno',
    ];

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->IdTurno,
                'text'  => $item->Turno
            ];
        });
    }
}
