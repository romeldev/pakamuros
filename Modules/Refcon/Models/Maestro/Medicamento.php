<?php

namespace Modules\Refcon\Models\Maestro;

class Medicamento extends _ModelMaestroRefcon {

    protected $table = 'RefMedicamentosV';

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

