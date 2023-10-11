<?php

namespace Modules\SISPRO\Models\Maestra;

use App\Models\ModelSISPRO;

class TipoPersonal extends ModelSISPRO
{
    protected $table = 'm_tipos_personal';

    protected $primaryKey =  'IdTipoPersonal';

    protected $keyType = 'string';

    protected $fillable = [
        'Descripcion'
    ];

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->IdTipoPersonal,
                'text'  => $item->Descripcion,
            ];
        });
    }
}
