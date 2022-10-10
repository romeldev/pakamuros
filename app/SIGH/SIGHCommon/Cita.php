<?php

namespace App\SIGH\SIGHCommon;

use App\Models\ModelSIGH;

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
    ];
}