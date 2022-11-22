<?php

namespace Modules\Caja\Models;

use App\Models\ModelSIGH;

class CajaEstadoComprobante extends ModelSIGH
{
    protected $table        = "CajaEstadosComprobante";
    protected $primaryKey   = "IdEstadoComprobante";

    protected $casts = [
        'IdEstadoComprobante' => 'integer',
    ];


    public function scopeDisplaySelect($query)
    {
        return $query->select('IdEstadoComprobante as value', 'Descripcion as text')->get();
    }
}
