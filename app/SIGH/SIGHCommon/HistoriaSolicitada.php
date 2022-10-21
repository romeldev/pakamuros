<?php

namespace App\SIGH\SIGHCommon;

use App\Models\ModelSIGH;

class HistoriaSolicitada extends ModelSIGH {

    protected $table = 'HistoriasSolicitadas';
    protected $primaryKey = 'IdHistoriaSolicitada';

    protected $fillable = [
        'IdHistoriaSolicitada',
        'IdPaciente',
        'FechaSolicitud',
        'HoraSolicitud',
        'FechaRequerida',
        'HoraRequerida',
        'IdMotivo',
        'IdServicio',
        'Observacion',
        'IdMovimiento',
        'IdEmpleadoSolicita',
        'FechaHoraReg',
        'IdAtencion',
    ];

    protected $casts = [
        'FechaSolicitud' => 'datetime',  
        'FechaRequerida' => 'datetime',  
    ];
}