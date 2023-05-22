<?php

namespace Modules\ConsultaExterna\Models\Odonto;

use Illuminate\Database\Eloquent\Model;

class NivelExpCaries extends Model
{

    protected $table = "ce_odont_niveles_exp_caries";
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
