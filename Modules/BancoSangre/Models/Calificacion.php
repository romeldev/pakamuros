<?php

namespace Modules\BancoSangre\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Calificacion extends Model
{

    protected $table = "bs_calificaciones";

    protected $fillable = [
        "precalifica",
        "estado"
    ];

    const PENDIENTE = 1;
    const APTO = 2;
    const NO_APTO_TEMPORAL = 3;
    const NO_APTO_PERMANENTE = 4;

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
