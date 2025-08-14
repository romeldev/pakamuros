<?php

namespace Modules\Imagenologia\Models;

use App\Models\ModelSIGH;

class TipoModalidad extends ModelSIGH
{
    protected $table = "RISTiposModalidades";
    public $incrementing    = true;
    protected $primaryKey   = "IdTipoModalidad";

    protected $fillable = [
        'TipoModalidad',
        'Descripcion',
        'Activo',
        'OrdenReqInfSeguro',
        'OrdenReqInfPreAutorizadaSeguro',
        'OrdenReqDuracion',
    ];

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->IdTipoModalidad,
                'text'  => $item->TipoModalidad,
                'disabled' => !$item->Activo,
            ];
        });
    }
}
