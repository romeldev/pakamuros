<?php

namespace Modules\Farmacia\Models;

use App\Models\ModelSIGH;

class EstadoRecepcion extends ModelSIGH
{
    protected $table        = "FarmEstadosRecepcion";
    protected $primaryKey   = "IdEstado";

    protected $fillable = [
        'IdEstado',
        'Descripcion',
        'Color',
    ];

    public function scopeDisplaySelect($builder)
    {
        return $builder->orderBy('Descripcion')->get()->transform(function ($item) {
            return [
                'value' => $item->IdEstado,
                'text'  => $item->Descripcion,
            ];
        });
    }
}
