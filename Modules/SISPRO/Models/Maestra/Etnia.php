<?php

namespace Modules\SISPRO\Models\Maestra;

use App\Models\ModelSISPRO;

class Etnia extends ModelSISPRO
{
    protected $table = 'm_etnias';

    protected $primaryKey =  'IdEtnia';

    protected $keyType = 'string';

    protected $fillable = [
        'Descripcion',
        'OtraDenominacion',
    ];


    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->IdEtnia,
                'text'  => $item->Descripcion,
            ];
        });
    }
}
