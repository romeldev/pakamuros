<?php

namespace App\SIGH\SIGHCommon;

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
        'FechaRequerida' => 'datetime',  
    ];
}