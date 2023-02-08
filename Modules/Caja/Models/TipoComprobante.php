<?php

namespace Modules\Caja\Models;

use App\Models\ModelSIGH;

class TipoComprobante extends ModelSIGH
{
    protected $table        = "CajaTiposComprobante";
    public $incrementing    = false;
    protected $primaryKey   = 'IdTipoComprobante';

    public function scopeDisplaySelect($query)
    {
        return $query->orderBy('Descripcion')
            ->get();
    }
}
