<?php

namespace Modules\CentroQuirurgico\Models;

use App\Models\ModelBase;

class RQTipoRiesgo extends ModelBase
{
    protected $table = 'CqxRQTiposRiesgos';
    public $primaryKey = 'IdTipoRiesgo';
    public $timestamps = false;

    protected $fillable = [
        'Descripcion',
    ];
    public function scopeDisplaySelect($query)
    {
        return $query->get()->transform(function ($row) {
            return [
                'value' => $row->IdTipoRiesgo,
                'text'  =>  $row->Descripcion,
                'color' => $row->Color,
            ];
        });
    }
}
