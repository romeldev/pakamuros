<?php

namespace Modules\Epidemio\Models;

use App\Models\ModelBase;

class TipoDiabetes extends ModelBase
{
    protected $table        = "EpidemioTiposDiabetes";
    protected $primaryKey   = "CodigoEpidemio";
    public $timestamps      = false;

    protected $fillable     = [
        "CodigoEpidemio",
        "Descripcion",
    ];

    protected $casts = [
        'CodigoEpidemio' => 'integer',
    ];

    public function scopeDisplaySelect($query)
    {
        return $query->orderBy('Descripcion', 'ASC')->get()->transform( function($row) {
            return [
                'value' => $row->CodigoEpidemio,
                'text' => $row->Descripcion
            ];
        });
    }
}
