<?php

namespace Modules\CentroQuirurgico\Models;

use App\Models\ModelBase;

class SOPTurno extends ModelBase
{
    protected $table = 'cqx_sop_turnos';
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
