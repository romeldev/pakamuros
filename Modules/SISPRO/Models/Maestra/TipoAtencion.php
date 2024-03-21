<?php

namespace Modules\SISPRO\Models\Maestra;

use App\Models\ModelSISPRO;

class TipoAtencion extends ModelSISPRO
{
    protected $table = 'm_tipos_atenciones';

    protected $primaryKey =  'IdTipoAtencion';

    const SIN_TIPO = 0;
    const AMBULATORIA = 1;
    const REFERENCIA = 2;
    const EMERGENCIA = 3;

    protected $fillable = [
        'Descripcion'
    ];

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->IdTipoAtencion,
                'text'  => $item->Descripcion,
            ];
        });
    }
}
