<?php

namespace App\SIGH\Models\Maestra;

use App\Models\ModelSIGH;

class TipoNumeracionHistoria extends ModelSIGH
{

    protected $table = 'TiposNumeracionHistoria';

    protected $primaryKey = 'IdTipoNumeracion';

    protected $casts = [
        'Descripcion' => 'string',
        'IdTipoNumeracion' => 'integer',
    ];

    public function scopeDisplaySelect($query)
    {
        return $query->select('IdTipoNumeracion', 'Descripcion')->get()->transform(function ($item) {
            return [
                'value' => $item->IdTipoNumeracion,
                'text' => $item->Descripcion
            ];
        })->toArray();
    }
}
