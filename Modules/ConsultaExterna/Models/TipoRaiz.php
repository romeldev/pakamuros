<?php

namespace Modules\ConsultaExterna\Models;

use Illuminate\Database\Eloquent\Model;

class TipoRaiz extends Model
{

    protected $table = "ce_odont_tipos_raiz";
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
