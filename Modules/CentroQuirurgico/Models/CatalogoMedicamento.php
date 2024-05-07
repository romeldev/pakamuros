<?php

namespace Modules\CentroQuirurgico\Models;

use App\Models\ModelBase;

class CatalogoMedicamento extends ModelBase {

    protected $table = 'CatalogoMedicamentosV';

    protected $primaryKey = 'IdProducto';

    public $timestamps = false;

    protected $fillable = [
        'Codigo',
        'Nombre',
        'Denominacion',
        'Concentracion',
        'Presentacion',
        'FormaFarmaceutica',
        'TipoProducto',
    ];

    protected $casts = [
        'TipoProducto' => 'integer',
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

