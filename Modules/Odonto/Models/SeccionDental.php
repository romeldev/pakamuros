<?php

namespace Modules\Odonto\Models;

use App\Models\ModelBase;

class SeccionDental extends ModelBase
{

    protected $table = "OdontoSeccionesDentales";
    public $timestamps = false;

    protected $fillable = [
        "nombre",
        "clave",
        "descripcion",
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

    public function dientes()
    {
        return $this->hasMany(Diente::class);
    }
}
