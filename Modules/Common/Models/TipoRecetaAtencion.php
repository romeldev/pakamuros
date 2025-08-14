<?php

namespace Modules\Common\Models;

use App\Models\ModelSIGH;

class TipoRecetaAtencion extends ModelSIGH
{
    protected $primaryKey   = "Id";
    protected $table = 'TipoRecetaAtencion';

    const RECETA_ESPECIAL = 5;

    protected $fillable = [
        'Tipo',
        'Activo',
        'Codigo',
    ];

    public function scopeDisplaySelect($builder)
    {
        return $builder->orderBy('Id')->get()->transform(function ($item) {
            return [
                'value' => $item->Id,
                'text'  => $item->Tipo,
                'Codigo' => $item->Codigo
            ];
        });
    }
}
