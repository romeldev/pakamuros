<?php

namespace App\SIGH\Models\Common;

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
        'FechaSolicitud' => 'date',
        'FechaRequerida' => 'date',
        'FechaHoraReg' => 'datetime',
    ];
}
