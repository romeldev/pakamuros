<?php

namespace App\SIGH\Models\Maestra;

use App\Models\ModelSIGH;

class MotivoMovimientoHistoria extends ModelSIGH {

    protected $table = 'MotivosMovimientoHistoria';

    protected $primaryKey = null;

    public $incrementing = false;

    protected $fillable = [
        'IdMotivo',
        'Descripcion',
    ];

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->IdMotivo,
                'text'  => $item->Cargo,
            ];
        });
    }
}
