<?php

namespace Modules\SISPRO\Models\Maestra;

use App\Models\ModelSISPRO;

class Sexo extends ModelSISPRO
{
    protected $table = 'm_sexos';

    protected $primaryKey =  'IdSexo';

    const MASCULINO = 1;
    
    const FEMENINO = 0;

    protected $fillable = [
        'Descripcion'
    ];

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->IdSexo,
                'text'  => $item->Descripcion
            ];
        });
    }
}
