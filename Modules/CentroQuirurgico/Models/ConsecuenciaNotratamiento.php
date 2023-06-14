<?php

namespace Modules\CentroQuirurgico\Models;

use App\Models\ModelBase;

class ConsecuenciaNotratamiento extends ModelBase
{
    protected $table = 'cqx_consecuencias_notratamiento';
    public $timestamps = false;

    protected $fillable = [
        "descripcion",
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
