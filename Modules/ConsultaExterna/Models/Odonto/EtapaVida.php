<?php

namespace Modules\ConsultaExterna\Models\Odonto;

use Illuminate\Database\Eloquent\Model;

class EtapaVida extends Model
{

    protected $table = "ce_etapas_vida";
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
