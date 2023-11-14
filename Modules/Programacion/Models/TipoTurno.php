<?php

namespace Modules\Programacion\Models;
use App\Models\ModelSISRRHH;



class TipoTurno extends ModelSISRRHH
{
    protected $table = 'TipoTurno'; 
    protected $primaryKey = 'IdTipoTurno';
    protected $fillable = [
        'Codigo',
        'Turno'
    ];

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->IdTipoTurno,
                'text'  => $item->Turno
            ];
        });
    }

}
