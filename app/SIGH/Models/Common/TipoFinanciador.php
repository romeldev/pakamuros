<?php

namespace App\SIGH\Models\Common;

use App\Models\ModelSIGH;

class TipoFinanciador extends ModelSIGH {

    protected $table = 'TipoFinanciador';

    protected $primaryKey = 'idTipoFinanciador';

    protected $fillable = [
        'idTipoFinanciador',
        'nombre',
        'denominacion',
        'codigo'
    ];

    protected $casts = [
        'idTipoFinanciador'         => 'integer',
    ];

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value'     => $item->idTipoFinanciador,
                'text'      => $item->nombre,
                'codigo'    => $item->codigo
            ];
        });
    }

}
