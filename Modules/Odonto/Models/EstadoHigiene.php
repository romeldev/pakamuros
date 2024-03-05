<?php

namespace Modules\Odonto\Models;

use Illuminate\Database\Eloquent\Model;

class EstadoHigiene extends Model
{

    protected $table = "OdontoEstadosHigiene";
    public $timestamps = false;

    protected $fillable = [
        "nombre",
        "rango",
        "activo"
    ];

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->id,
                'text'  => $item->nombre . ' (' . $item->rango . ')'
            ];
        });
    }
}
