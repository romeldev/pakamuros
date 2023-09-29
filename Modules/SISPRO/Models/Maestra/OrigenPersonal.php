<?php

namespace Modules\SISPRO\Models\Maestra;

use App\Models\ModelSISPRO;

class OrigenPersonal extends ModelSISPRO
{
    protected $table = 'm_origenes_personal';

    protected $primaryKey =  'IdOrigenPersonal';

    const DEL_ESTABLECIMIENTO = 1;
    const ITINERANTE = 2;
    const PLAN_MAS_SALUD = 3;
    const ORFERTA_FLEXIBLE = 4;
    const TELESALUD = 3;

    protected $fillable = [
        'Descripcion'
    ];

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->IdOrigenPersonal,
                'text'  => $item->Descripcion,
            ];
        });
    }
}
