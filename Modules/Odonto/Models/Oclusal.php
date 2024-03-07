<?php

namespace Modules\Odonto\Models;

use App\Models\ModelBase;

class Oclusal extends ModelBase
{
    protected $table = "OdontoOclusales";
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

    public function dientes()
    {
        return $this->hasMany(Diente::class);
    }
}
