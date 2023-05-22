<?php

namespace Modules\ConsultaExterna\Models\Odonto;

use Illuminate\Database\Eloquent\Model;

class NivelEstadoHigiene extends Model
{

    protected $table = "ce_odont_niveles_estado_higiene";
    public $timestamps = false;

    protected $fillable = [
        "nombre",
        "rango",
        "activo"
    ];

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->id,
                'text'  => $item->nombre . ' (' . $item->rango . ')'
            ];
        });
    }
}
