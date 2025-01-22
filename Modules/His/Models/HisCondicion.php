<?php

namespace Modules\His\Models;

use App\Models\ModelBase;

class HisCondicion extends ModelBase
{
    protected $table = 'HisCondiciones';
    protected $primaryKey   = "IdCondicion";
    public $timestamps      = false;

    protected $fillable = [
        "IdCondicion",
        "Descripcion",
        "Estado",
    ];

    public $casts = [
    ];

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->IdCondicion,
                'text'  => $item->Descripcion,
            ];
        });
    }


}
