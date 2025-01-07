<?php

namespace Modules\Caja\Models;

use App\Models\ModelSIGH;
use Illuminate\Database\Eloquent\Model;

class EstadoFacturacion extends ModelSIGH
{
    protected $table        = "EstadosFacturacion";
    public $timestamps      = false;
    protected $primaryKey   = "IdEstadoFacturacion";

    protected $casts = [
        'IdEstadoFacturacion' => 'integer',
        'Descripcion'         => 'string',
    ];

    public function scopeDisplaySelect($query)
    {
        return $query->orderBy('Descripcion', 'ASC')->get()->transform( function($row) {
            return [
                'value' => $row->IdEstadoFacturacion,
                'text' => $row->Descripcion
            ];
        });
    }

    public function getPorPagarAttribute()
    {
        return $this->IdEstadoFacturacion == 3
            || $this->IdEstadoFacturacion == 6
            || $this->IdEstadoFacturacion == 9
            || $this->IdEstadoFacturacion == 15;
    }
}
