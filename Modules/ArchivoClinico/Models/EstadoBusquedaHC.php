<?php

namespace Modules\ArchivoClinico\Models;

use App\Models\ModelBase;

class EstadoBusquedaHC extends ModelBase
{
    protected $table = 'arch_estados_busqueda_hc';

    public function scopeDisplaySelect($builder)
    {
        return $builder->OrderBy('nombre')->get()
            ->transform(function ($item) {
                return [
                    'value' => $item->id,
                    'text'  => $item->nombre,
                    'color' => $item->color,
                ];
            });
    }
}
