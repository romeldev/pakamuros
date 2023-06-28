<?php

namespace Modules\SISPRO\Models\Maestra;

use App\Models\ModelSISPRO;

class DestinoAsegurado extends ModelSISPRO
{
    protected $table = 'm_destinos_asegurado';

    protected $primaryKey =  'IdDestinoAsegurado';

    const ALTA = 1;
    const CITA = 2;
    const HOS = 8;
    const REF_EMER = 3;
    const REF_CE = 4;
    const REF_APOYO_DX = 5;
    const CONTRA_REF = 6;
    const FALLECIDO = 7;
    const CORTE_ADMIN = 9;

    protected $fillable = [
        'Descripcion'
    ];

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->IdDestinoAsegurado,
                'text'  => $item->Descripcion,
            ];
        });
    }
}
