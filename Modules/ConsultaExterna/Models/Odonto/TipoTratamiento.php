<?php

namespace Modules\ConsultaExterna\Models\Odonto;

use Illuminate\Database\Eloquent\Model;

class TipoTratamiento extends Model
{

    protected $table = "ce_odonto_tipos_tratamientos";

    protected $fillable = [
        "nombre",
        "estado"
    ];

    public function scopeDisplaySelect($query)
    {
        return $query->where('estado', true)->get(['id', 'nombre']);
    }
}
