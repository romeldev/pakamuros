<?php

namespace Modules\Epidemio\Models\Diabetes;

use App\Models\ModelBase;

class TipoDiabetes extends ModelBase
{
    protected $table        = "DiabetesTipos";
    protected $primaryKey   = "IdTipoDiabetes";
    public $timestamps      = false;

    protected $fillable     = [
        "Descripcion",
    ];

    public function scopeDisplaySelect($query)
    {
        return $query->orderBy('Descripcion', 'ASC')->get()->transform( function($row) {
            return [
                'value' => $row->IdTipoDiabetes,
                'text' => $row->Descripcion
            ];
        });
    }
}
