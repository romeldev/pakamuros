<?php

namespace Modules\ConsultaExterna\Models;

use App\Models\ModelSIGH;
use Carbon\Carbon;

class Cita extends ModelSIGH
{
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
        'IdPaciente' => 'integer',
        'IdEstadoCita' => 'integer',
        'IdAtencion' => 'integer',
        'IdMedico' => 'integer',
        'IdEspecialidad' => 'integer',
        'IdServicio' => 'integer',
        'IdProgramacion' => 'integer',
        'IdProducto' => 'integer',
        'FechaSolicitud' => 'date',
        'EsCitaAdicional' => 'boolean',
        'FechaReferencia' => 'string',
    ];

    public function getFechaReferenciaAttribute()
    {
        $fecha = $this->attributes['FechaReferencia'];

        if(trim($fecha)!==''){
            return Carbon::createFromFormat('d/m/Y', $fecha);
        }else {
            return null;
        }
    }

    public function getFechaInicioAttribute()
    {
        return Carbon::parse($this->Fecha->format('Y-m-d').' '.$this->HoraInicio);
    }

    public function getFechaFinAttribute()
    {
        if($this->HoraInicio > $this->HoraFin) {
            return Carbon::parse($this->Fecha->format('d-m-Y').' '.$this->HoraFin)->addDay();
        }else {
            return Carbon::parse($this->Fecha->format('Y-m-d').' '.$this->HoraFin);
        }
    }
}
