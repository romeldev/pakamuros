<?php

namespace Modules\Epidemio\Models\Diabetes;

use App\Models\ModelBase;

class TipoCaso extends ModelBase
{
    protected $table        = "DiabetesTiposCasos";
    protected $primaryKey   = "IdTipoCaso";
    public $timestamps      = false;

    protected $fillable     = [
        "Descripcion",
    ];

    public function scopeDisplaySelect($query)
    {
        return $query->orderBy('Descripcion', 'ASC')->get()->transform( function($row) {
            return [
                'value' => $row->IdTipoCaso,
                'text' => $row->Descripcion
            ];
        });
    }
}
