<?php

namespace App\SIGH\SIGHModels\Maestra;

use App\Models\ModelSIGH;

class ClasificacionDx extends ModelSIGH {

    protected $table = 'ClasificacionDiagnosticos';

    protected $primaryKey = 'IdClasificacionDx';

    protected $fillable = [
        'Descripcion',
    ];

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->IdClasificacionDx,
                'text'  => $item->Descripcion
            ];
        });
    }
}
