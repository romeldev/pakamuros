<?php

namespace Modules\SISPRO\Models\Maestra;

use App\Models\ModelSISPRO;

class EstadoFua extends ModelSISPRO
{
    protected $table = 'm_estados_fua';

    protected $primaryKey =  'IdEstado';

    const ABIERTO = 1;
    const CERRADO = 2;
    const EMPAQUETADO = 3;
    const ENVIADO = 4;
    const OBSERVADO = 5;


    protected $fillable = [
        'Descripcion',
        'Color',
    ];

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->IdEstado,
                'text'  => $item->Descripcion,
                'Color'  => $item->Color,
            ];
        });
    }
}
