<?php

namespace Modules\CentroQuirurgico\Models;

use Illuminate\Database\Eloquent\Model;

class Complicacion extends Model
{
    protected $table = 'cqx_complicaciones';
    protected $fillable = [
        "tipo_complicacion_id",
        "descripcion"
    ];

    public function scopeDisplaySelect($query)
    {
        return $query->orderBy('descripcion')->get()->map(function ($row) {
            $row->descripcion = $row->tipoComplicacion->descripcion . ' - ' . $row->descripcion;
            return $row;
        });
    }

    public function tipoComplicacion()
    {
        return $this->belongsTo(TipoComplicacion::class, 'tipo_complicacion_id');
    }
}
