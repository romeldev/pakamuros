<?php

namespace Modules\Caja\Models;

use App\Models\ModelBase;

class FactTipoOperacion extends ModelBase
{
    protected $table        = "HGJ_FACTURACION_TIPO_OPERACION";
    public $incrementing    = false;
    public $timestamps      = false;

    public function scopeDisplaySelect($query)
    {
        return $query->orderBy('descripcion', 'ASC')->get()->transform( function($row) {
            return [
                'value' => $row->id,
                'text' => $row->descripcion
            ];
        });
    }
}
