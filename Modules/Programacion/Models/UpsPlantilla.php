<?php

namespace Modules\Programacion\Models;

use App\Models\ModelSISRRHH;


class UpsPlantilla extends ModelSISRRHH
{
    protected $table = 'UpsPlantilla'; 
    protected $primaryKey = 'IdUpsPlantilla';
    protected $fillable = [
        'Denominacion',
        'CodigoSuSalud'
    ];

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->IdUpsPlantilla,
                'text'  => $item->Denominacion
            ];
        });
    }    
 
}
