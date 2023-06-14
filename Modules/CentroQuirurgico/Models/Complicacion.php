<?php

namespace Modules\CentroQuirurgico\Models;

use App\Models\ModelBase;

class Complicacion extends ModelBase
{
    protected $table = 'cqx_complicaciones';
    protected $fillable = [
        "tipo_complicacion_id",
        "descripcion"
    ];

    public function scopeDisplaySelect($query)
    {
        return $query->orderBy('descripcion')->get()->transform(function ($row) {
            return [
                'value' => $row->id,
                'text' =>  $row->descripcion . ' - ' . $row->tipoComplicacion->descripcion
            ];
        });
    }

    public function tipoComplicacion()
    {
        return $this->belongsTo(TipoComplicacion::class, 'tipo_complicacion_id');
    }
}
