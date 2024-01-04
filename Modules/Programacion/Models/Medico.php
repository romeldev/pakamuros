<?php

namespace Modules\Programacion\Models;
use App\Models\ModelSIGH;
use Modules\Common\Models\Empleado;

class Medico extends ModelSIGH
{
    protected $table = 'Medicos';
    protected $primaryKey = 'IdMedico';

    protected $fillable = [
        'Colegiatura',
        'IdEmpleado',
        'LoteHIS',
        'idColegioHIS',
        'rne',
        'egresado',
    ];

    protected $casts = [
        'IdEmpleado' => 'integer',
        'egresado' => 'boolean',
    ];

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->IdMedico,
                'text'  => $item->DatoMedico,
            ];
        });
    }

    public function empleado()
    {
        return $this->belongsTo(Empleado::class, 'IdEmpleado', 'IdEmpleado')->withDefault();
    }
    public function getDatoMedicoAttribute()
    {
        return $this->Empleado->ApellidosNombres;
    }
}
