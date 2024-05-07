<?php

namespace Modules\CentroQuirurgico\Models;

use App\Models\ModelBase;

class CatalogoServicio extends ModelBase {

    protected $table = 'CatalogoServiciosV';

    protected $primaryKey = 'IdProducto';

    public $timestamps = false;

    protected $fillable = [
        'Codigo',
        'Nombre',
        'CodigoCpt',
    ];

    protected $casts = [
        'Nombre' => 'string',
    ];

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->IdProducto,
                'text'  => $item->Codigo.' - '.$item->Nombre,
            ];
        });
    }
}

