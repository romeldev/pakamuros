<?php

namespace Modules\Libreria\Models;

use App\Models\ModelBase;

class Etiqueta extends ModelBase
{
    protected $table = 'LibEtiquetas';
    protected $primaryKey = 'IdEtiqueta';
    protected $fillable = [
        'Nombre',
        'Estado'
    ];

    protected $casts = [
        'Estado' => 'boolean'
    ];


    public function scopeDisplaySelect($builder)
    {
        return $builder->orderBy('Nombre')->get()->transform(function ($item) {
            return [
                'value' => $item->IdEtiqueta,
                'text'  => $item->Nombre,
                'disabled' => !$item->Estado
            ];
        });
    }


}
