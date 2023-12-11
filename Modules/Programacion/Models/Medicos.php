<?php

namespace Modules\Programacion\Models;
use App\Models\ModelSISRRHH;
use Modules\Common\Models\Empleado;

class Medicos extends ModelSISRRHH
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
                'text'  => $item->DatosMedico,
            ];
        });
    }

    public function empleados()
    {
        return $this->belongsTo(Empleado::class, 'IdEmpleado', 'IdEmpleado')->withDefault();
    }
    public function getDatosMedicoAttribute()
    {
        return $this->Empleados->ApellidosNombres;
    }
}
