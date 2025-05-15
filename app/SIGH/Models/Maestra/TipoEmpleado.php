<?php

namespace App\SIGH\Models\Maestra;

use App\Models\ModelSIGH;
use Modules\Common\Models\HisProfesion;
use Modules\Refcon\Models\Maestro\Profesion;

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
        'CodigoEmpleadoRefcon'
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

    public function profesionHis()
    {
        return $this->belongsTo(HisProfesion::class, 'TipoEmpleadoHIS', 'IdProfesion');
    }

    public function profesionRefcon()
    {
        return $this->belongsTo(Profesion::class, 'CodigoProfesionRefcon', 'Codigo')->withDefault();
    }
}
