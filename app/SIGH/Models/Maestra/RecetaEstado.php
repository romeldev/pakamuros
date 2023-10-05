<?php

namespace App\SIGH\Models\Maestra;

use App\Models\ModelSIGH;

class RecetaEstado extends ModelSIGH {

    protected $table = 'RecetaEstados';

    protected $primaryKey = 'idEstado';

    const ANULADO = 0;

    const REGISTRADO = 1;

    const DESPACHADO = 2;

    const CON_BOLETA = 3;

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
