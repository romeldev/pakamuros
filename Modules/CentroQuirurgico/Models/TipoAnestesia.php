<?php

namespace Modules\CentroQuirurgico\Models;

use App\Models\ModelBase;

class TipoAnestesia extends ModelBase
{
    protected $table = 'cqx_tipos_anestesia';
    protected $fillable = [
        "descripcion",
        "activo"
    ];

    public function scopeDisplaySelect($query)
    {
        return $query->orderBy('descripcion')->get()->transform(function ($row) {
            return [
                'value' => $row->id,
                'text' =>  $row->descripcion
            ];
        });
    }
}
