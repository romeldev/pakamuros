<?php

namespace Modules\ArchivoClinico\Models;

use App\Models\ModelSIGH;

class SolicitudHistoria extends ModelSIGH
{
    protected $table = 'HistoriasSolicitadas';

    protected $primaryKey = 'IdHistoriaSolicitada';

    protected $fillable = [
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
        'IdPaciente' => 'integer',
        'FechaSolicitud' => 'date',
        'FechaRequerida' => 'date',
        'IdMotivo' => 'integer',
        'IdServicio' => 'integer',
        'IdMovimiento' => 'integer',
        'IdEmpleadoSolicita' => 'integer',
        'FechaHoraReg' => 'datetime',
        'IdAtencion' => 'integer',
    ];
}
