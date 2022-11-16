<?php

namespace Modules\Caja\Models;

use App\Models\ModelSIGH;

class CajaEstadoComprobante extends ModelSIGH
{
    protected $table        = "CajaTurno";
    public $timestamps      = false;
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
