<?php

namespace Modules\Programacion\Models;

use App\Models\ModelSISRRHH;


class ServicioPlantilla extends ModelSISRRHH
{
    protected $table = 'ServicioPlantilla'; 
    protected $primaryKey = 'IdServicioPlantilla';
    protected $fillable = [
        'Denominacion',
        'CodigoSuSalud'
    ];

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->IdServicioPlantilla,
                'text'  => $item->Denominacion
            ];
        });
    }   
}
