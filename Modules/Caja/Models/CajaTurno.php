<?php

namespace Modules\Caja\Models;

use App\Models\ModelSIGH;

class CajaTurno extends ModelSIGH
{
    protected $table        = "CajaTurno";
    protected $primaryKey   = "IdTurno";

    protected $casts = [
        'IdTurno' => 'integer',
        'Descripcion' => 'string',
    ];

    public function scopeDisplaySelect($query)
    {
        return $query->orderBy('Descripcion', 'ASC')->get()->transform( function($row) {
            return [
                'value' => $row->IdTurno,
                'text' => $row->Descripcion
            ];
        });
    }
}
