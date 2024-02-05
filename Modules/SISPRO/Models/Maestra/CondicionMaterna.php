<?php

namespace Modules\SISPRO\Models\Maestra;

use App\Models\ModelSISPRO;

class CondicionMaterna extends ModelSISPRO
{
    protected $table = 'm_condiciones_maternas';

    protected $primaryKey =  'IdCondicionMaterna';

    const NO_GESTANTE = 0;	
    const GESTANTE = 1;	
    const PUERPERA = 2;	

    protected $fillable = [
        'Descripcion'
    ];

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->IdCondicionMaterna,
                'text'  => $item->Descripcion,
            ];
        });
    }
}
