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
