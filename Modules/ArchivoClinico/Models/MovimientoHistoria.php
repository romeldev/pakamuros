<?php

namespace Modules\ArchivoClinico\Models;

use App\Models\ModelSIGH;

class MovimientoHistoria extends ModelSIGH
{
    protected $table = 'MovimientosHistoriaClinica';

    protected $primaryKey = 'IdMovimiento';

    protected $fillable = [
        'IdPaciente',
        'FechaMovimiento',
        'IdMotivo',
        'Observacion',
        'IdServicioOrigen',
        'IdServicioDestino',
        'NroFolios',
        'IdEmpleadoArchivo',
        'IdEmpleadoTransporte',
        'IdEmpleadoRecepcion',
        'IdGrupoMovimiento',
        'IdAtencion',
    ];

    protected $casts = [
        'IdPaciente' => 'integer',
        'FechaMovimiento' => 'datetime',
        'IdMotivo' => 'integer',
        'IdServicioOrigen' => 'integer',
        'IdServicioDestino' => 'integer',
        'NroFolios' => 'integer',
        'IdEmpleadoArchivo' => 'integer',
        'IdEmpleadoTransporte' => 'integer',
        'IdEmpleadoRecepcion' => 'integer',
        'IdGrupoMovimiento' => 'integer',
        'IdAtencion' => 'integer',
    ];
}
