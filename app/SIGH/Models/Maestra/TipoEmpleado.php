<?php

namespace App\SIGH\Models\Maestra;

use App\Models\ModelSIGH;

class TipoEmpleado extends ModelSIGH {

    protected $table = 'TiposEmpleado';

    protected $primaryKey = 'IdTipoEmpleado';

    protected $fillable = [
        'Descripcion',
        'TipoEmpleadoHIS',
        'EsProgramado',
        'TipoEmpleadoSIS',
        'EsColegiatura',
        'tipoEmpleadoSEM',
    ];

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->IdTipoEmpleado,
                'text'  => $item->Descripcion
            ];
        });
    }

    public function getIdTipoPersonalAttribute()
    {
        if($this->TipoEmpleadoSIS){
            return $this->TipoEmpleadoSIS? str_pad($this->TipoEmpleadoSIS, 2, '0', STR_PAD_LEFT): null;
        }else {
            return null;
        }
    }
}
