<?php

namespace Modules\His\Models;

use App\Models\ModelBase;

class HisTipoActividad extends ModelBase
{
    protected $table = 'HisTiposActividad';
    protected $primaryKey   = "Id";
    public $timestamps      = false;

    protected $fillable = [
        "Tipo",
        "Descripcion",
    ];

    public $casts = [
    ];

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->Id,
                'text'  => $item->Descripcion,
                'Id' => $item->Id,
            ];
        });
    }


}
