<?php

namespace Modules\Odonto\Models;

use App\Models\ModelBase;

class RiesgoCarie extends ModelBase
{

    protected $table = "OdontoRiesgosCaries";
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
