<?php

namespace Modules\Epidemio\Models\Diabetes;

use App\Models\ModelBase;

class EstadoCaso extends ModelBase
{
    protected $table        = "DiabetesEstadosCasos";
    protected $primaryKey   = "IdEstadoCaso";
    public $timestamps      = false;

    protected $fillable     = [
        "Descripcion",
    ];

    public function scopeDisplaySelect($query)
    {
        return $query->orderBy('Descripcion', 'ASC')->get()->transform( function($row) {
            return [
                'value' => $row->IdEstadoCaso,
                'text' => $row->Descripcion
            ];
        });
    }
}
