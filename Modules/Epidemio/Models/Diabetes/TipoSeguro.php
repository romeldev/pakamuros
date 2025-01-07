<?php

namespace Modules\Epidemio\Models\Diabetes;

use App\Models\ModelBase;

class TipoSeguro extends ModelBase
{
    protected $table        = "DiabetesTiposSeguros";
    protected $primaryKey   = "IdTipoSeguro";
    public $timestamps      = false;

    protected $fillable     = [
        "Descripcion",
    ];

    public function scopeDisplaySelect($query)
    {
        return $query->orderBy('Descripcion', 'ASC')->get()->transform( function($row) {
            return [
                'value' => $row->IdTipoSeguro,
                'text' => $row->Descripcion
            ];
        });
    }
}
