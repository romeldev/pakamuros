<?php

namespace Modules\Epidemio\Models\Diabetes;

use App\Models\ModelBase;

class IndicadorCumplimiento extends ModelBase
{
    protected $table        = "DiabetesIndicadoresCumplimientos";
    protected $primaryKey   = "IdIndicador";
    public $timestamps      = false;

    protected $fillable     = [
        "Descripcion",
    ];

    public function scopeDisplaySelect($query)
    {
        return $query->orderBy('Descripcion', 'ASC')->get()->transform( function($row) {
            return [
                'value' => $row->IdIndicador,
                'text' => $row->Descripcion
            ];
        });
    }
}
