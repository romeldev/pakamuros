<?php

namespace Modules\Refcon\Models;

use App\Models\ModelBase;

class CondicionPacienteCon extends ModelBase {

    protected $table = 'RefCondicionesPacienteCon';

    protected $primaryKey = 'IdCondicionPacienteCon';

    public $timestamps = false;

    protected $fillable = [
        'Codigo',
        'Descripcion',
    ];

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->IdCondicionPacienteCon,
                'text'  => $item->Descripcion,
            ];
        });
    }
}

