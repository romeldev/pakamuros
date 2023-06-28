<?php

namespace Modules\SISPRO\Models\Maestra;

use App\Models\ModelSISPRO;

class LugarAtencion extends ModelSISPRO
{
    protected $table = 'm_lugares_atencion';

    protected $primaryKey =  'IdLugarAtencion';

    protected $fillable = [
        'Descripcion'
    ];

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->IdLugarAtencion,
                'text'  => $item->Descripcion,
            ];
        });
    }
}
