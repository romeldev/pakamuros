<?php

namespace Modules\Odonto\Models;

use App\Models\ModelBase;

class ConsumoAzucar extends ModelBase
{

    protected $table = "OdontoConsumosAzucar";
    public $timestamps = false;

    protected $fillable = [
        "nombre",
        "activo"
    ];

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->id,
                'text'  => $item->nombre
            ];
        });
    }
}
