<?php

namespace Modules\His\Models;

use App\Models\ModelBase;

class HisTipoDocumento extends ModelBase
{
    protected $table = 'TiposDocHIS';
    protected $primaryKey   = "IdDocHis";
    public $timestamps      = false;

    protected $fillable = [
        "Codigo",
        "Descripcion",
    ];

    public $casts = [
    ];

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->IdDocHis,
                'text'  => $item->Descripcion,
            ];
        });
    }

}
