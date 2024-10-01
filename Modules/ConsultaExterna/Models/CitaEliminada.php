<?php

namespace Modules\ConsultaExterna\Models;

use App\Models\ModelSIGH;

class CitaEliminada extends ModelSIGH
{
    protected $table = 'CitasEliminadas';

    protected $primaryKey = 'IdCita';
    public $incrementing = false;

    protected $fillable = [
        'IdCita',
        'Fecha',
        'HoraInicio',
        'HoraFin',
        'IdPaciente',
        'IdAtencion',
        'IdMedico',
        'IdEspecialidad',
        'IdServicio',
        'IdProgramacion',
        'IdProducto',
        'FechaSolicitud',
        'HoraSolicitud',
        'EsCitaAdicional',
        'IdUsuario',
        'FechaDelete'
    ];

    protected $casts = [
        'IdCita' => 'integer',
        'Fecha' => 'date',
        'IdPaciente' => 'integer',
        'IdAtencion' => 'integer',
        'IdMedico' => 'integer',
        'IdEspecialidad' => 'integer',
        'IdServicio' => 'integer',
        'IdProgramacion' => 'integer',
        'IdProducto' => 'integer',
        'FechaSolicitud' => 'date',
        'EsCitaAdicional' => 'boolean',
        'IdUsuario' => 'integer',
        'FechaDelete' => 'datetime',
    ];

}
