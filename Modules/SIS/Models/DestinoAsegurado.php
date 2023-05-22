<?php

namespace Modules\SIS\Models;

use App\Models\ModelSIS;

class DestinoAsegurado extends ModelSIS {

    protected $table = 'a_destinoasegurado';

    protected $primaryKey =  'des_IdDestinoAsegurado';

    public $incrementing = false;

    protected $fillable = [
        'des_Descripcion',
        'des_Refiere',
        'des_IdEstado',
    ];

    protected $casts = [
        'des_IdDestinoAsegurado' => 'integer',
        'des_IdEstado' => 'integer',
    ];

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->des_IdDestinoAsegurado,
                'text'  => $item->des_Descripcion,
            ];
        });
    }
}
