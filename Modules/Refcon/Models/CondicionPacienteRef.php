<?php

namespace Modules\Refcon\Models;

use App\Models\ModelBase;

class CondicionPacienteRef extends ModelBase {

    protected $table = 'RefCondicionesPacienteRef';

    protected $primaryKey = 'IdCondicionPacienteRef';

    public $timestamps = false;

    protected $fillable = [
        'Codigo',
        'Descripcion',
    ];

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->IdCondicionPacienteRef,
                'text'  => $item->Descripcion,
            ];
        });
    }
}

