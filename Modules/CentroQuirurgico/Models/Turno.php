<?php

namespace Modules\CentroQuirurgico\Models;

use App\Models\ModelBase;

class Turno extends ModelBase
{
    protected $table = 'cqx_turnos';
    protected $fillable = [
        "descripcion",
        "sop",
        "activo"
    ];

    public $casts = [
        'sop'       => 'boolean',
        'activo'    => 'boolean'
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

    public function scopeIsSOP($query)
    {
        return $query->where('sop', true);
    }

    public function scopeIsNotSOP($query)
    {
        return $query->where('sop', false);
    }
}
