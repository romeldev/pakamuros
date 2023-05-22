<?php

namespace App\SIGH\Models\Common;

use App\Models\ModelSIGH;
use App\SIGH\Models\Maestra\MotivoMovimientoHistoria;

class MovimientoHistoriaClinica extends ModelSIGH {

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
        'IdMotivo' => 'integer',
        'IdServicioOrigen' => 'integer',
        'IdServicioDestino' => 'integer',
        'IdEmpleadoArchivo' => 'integer',
        'IdEmpleadoTransporte' => 'integer',
        'IdEmpleadoRecepcion' => 'integer',
        'IdGrupoMovimiento' => 'integer',
        'IdAtencion' => 'integer',
        'FechaMovimiento' => 'datetime',
    ];

    public function motivo()
    {
        return $this->belongsTo(MotivoMovimientoHistoria::class, 'IdMotivo', 'IdMotivo');
    }

    public function atencion()
    {
        return $this->belongsTo(Atencion::class, 'IdAtencion', 'IdAtencion');
    }
}
