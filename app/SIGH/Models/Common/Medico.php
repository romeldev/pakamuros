<?php

namespace App\SIGH\Models\Common;

use App\Models\ModelSIGH;
use App\SIGH\Models\Maestra\Especialidad;
use Modules\Common\Models\Empleado;
use App\SIGH\Models\ConsultaExterna\ProgramacionMedica;
use Modules\Common\Models\CatalogoEspecialidad;
use Modules\Common\Models\HisColegio;

class Medico extends ModelSIGH {

    protected $table = 'sigh.dbo.Medicos';
    protected $primaryKey = 'IdMedico';

    protected $fillable = [
        'Colegiatura',
        'IdEmpleado',
        'LoteHIS',
        'idColegioHIS',
        'rne',
        'egresado',
        'IdEspecialidad',
    ];

    protected $casts = [
        'IdEspecialidad' => 'integer',
        'IdEmpleado' => 'integer',
        'egresado' => 'boolean',
    ];

    public function scopeDisplaySelect($query)
    {
        return $query->join('Empleados as e', 'e.IdEmpleado', '=', 'Medicos.IdEmpleado')
            ->orderBy('e.ApellidoPaterno')
            ->where('e.esActivo', true)
            ->orderBy('e.ApellidoMaterno')
            ->orderBy('e.Nombres')
            ->with('empleado')
            ->get()
            ->map(function ($medico) {
                return [
                    'value' => $medico->empleado->IdEmpleado,
                    'text' => $medico->empleado->ApellidosNombres
                ];
            });
    }    

    public function empleado()
    {
        return $this->belongsTo(Empleado::class, 'IdEmpleado', 'IdEmpleado')->withDefault();
    }

    public function medicoEspecialidades()
    {
        return $this->hasMany(MedicoEspecialidad::class, 'IdMedico', 'IdMedico');
    }

    public function especialidades()
    {
        return $this->hasManyThrough(Especialidad::class, MedicoEspecialidad::class, 'IdMedico', 'IdEspecialidad', 'IdMedico', 'IdEspecialidad');
    }

    public function especialidades2()
    {
        return $this->belongsToMany(Especialidad::class, 'MedicosEspecialidad', 'IdMedico', 'IdEspecialidad', 'IdMedico', 'IdEspecialidad');
    }


    public function servicios()
    {
        return $this->hasManyThrough(Servicio::class, MedicoEspecialidad::class, 'IdMedico', 'IdEspecialidad', 'IdMedico', 'IdEspecialidad');
    }

    public function programacionesMedicas()
    {
        return $this->hasMany(ProgramacionMedica::class, 'IdMedico', 'IdMedico');
    }

    public function especialidad()
    {
        return $this->belongsTo(CatalogoEspecialidad::class, 'IdEspecialidad', 'IdEspecialidad')->withDefault();
    }

    public function colegio()
    {
        return $this->belongsTo(HisColegio::class, 'idColegioHIS', 'IdColegio')->withDefault();
    }
}
