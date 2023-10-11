<?php

namespace Modules\SISPRO\Models\Maestra;

use App\Models\ModelSISPRO;

class ModalidadAtencion extends ModelSISPRO
{
    protected $table = 'm_modalidades_atenciones';

    protected $primaryKey =  'IdModalidadAtencion';

    const ATENCION_DIRECTA = 1;

    protected $fillable = [
        'Descripcion'
    ];

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->IdModalidadAtencion,
                'text'  => $item->Descripcion,
            ];
        });
    }
}
