<?php

namespace App\SIGH\Models\Common;

use App\Models\ModelSIGH;
use Carbon\Carbon;

class Cita extends ModelSIGH {

    protected $table = 'Citas';

    protected $primaryKey = 'IdCita';

    protected $fillable = [
        'Fecha',
        'HoraInicio',
        'HoraFin',
        'IdPaciente',
        'IdEstadoCita',
        'IdAtencion',
        'IdMedico',
        'IdEspecialidad',
        'IdServicio',
        'IdProgramacion',
        'IdProducto',
        'FechaSolicitud',
        'HoraSolicitud',
        'EsCitaAdicional',
        'FechaReferencia',
    ];

    protected $casts = [
        'Fecha' => 'date',
        'FechaSolicitud' => 'date',

        'IdPaciente' => 'integer',
        'IdEstadoCita' => 'integer',
        'IdAtencion' => 'integer',
        'IdMedico' => 'integer',
        'IdEspecialidad' => 'integer',
        'IdServicio' => 'integer',
        'IdProgramacion' => 'integer',
        'IdProducto' => 'integer',
    ];

    public function atencion()
    {
        return $this->belongsTo(Atencion::class, 'IdAtencion', 'IdAtencion');
    }

    public function medico()
    {
        return $this->belongsTo(Medico::class, 'IdMedico', 'IdMedico');
    }

    public function servicio()
    {
        return $this->belongsTo(Servicio::class, 'IdServicio', 'IdServicio');
    }

    public function paciente(){
        return $this->belongsTo(Paciente::class, 'IdPaciente', 'IdPaciente');
    }

    public function getFechaRefAttribute()
    {
        $fecha = $this->FechaReferencia;

        if(trim($fecha)!==''){
            return Carbon::createFromFormat('d/m/Y', $fecha);
        }else {
            return null;
        }
    }
}
