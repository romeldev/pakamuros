<?php

namespace Modules\Odonto\Models;

use App\Models\ModelBase;

class Oclusion extends ModelBase
{
    protected $table = "OdontoOclusiones";
    public $timestamps = false;

    protected $fillable = [
        "nombre",
        "estado"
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
