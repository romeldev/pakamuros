<?php

namespace App\SIGH\SIGHModels\Maestra;

use App\Models\ModelSIGH;

class RecetaEstado extends ModelSIGH {

    protected $table = 'RecetaEstados';

    protected $primaryKey = 'idEstado';

    protected $fillable = [
        'Estado',
    ];

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->idEstado,
                'text'  => $item->Estado
            ];
        });
    }

}
