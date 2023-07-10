<?php

namespace Modules\SISPRO\Models\Maestra;

use App\Models\ModelSISPRO;

class Especialidad extends ModelSISPRO
{
    protected $table = 'm_especialidades';

    protected $primaryKey =  'IdEspecialidad';

    protected $keyType = 'string';

    protected $fillable = [
        'Descripcion'
    ];

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->IdEspecialidad,
                'text'  => $item->Descripcion,
            ];
        });
    }
}
