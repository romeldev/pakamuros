<?php

namespace Modules\Common\Models;

use App\Models\ModelSIGH;
use App\SIGH\Models\Common\Atencion;

class SolicitudProcedimientoCab extends ModelSIGH {

    public $timestamps = true;
    protected $table = 'SolicitudProcedimientosCab';
    protected $primaryKey = 'IdSolicitudProcedimientoCab';
    const CREATED_AT = 'FechaRegistro';
    const UPDATED_AT = 'FechaModificacion';

    protected $fillable = [
        'Fecha',
        'FechaCaducidad',
        'IdEstado',
        'IdEvolucion',
        'Indicaciones',
        'IdCuenta',
        'IdPaciente',
        'IdUsuario',
        'FechaRegistro',
        'FechaModificacion',
    ];

    protected $casts = [
        'IdCuenta' => 'integer',
        'IdProducto' => 'integer',
        'IdUsuario' => 'integer',
        'FechaRegistro' => 'datetime',
        'Estado' => 'integer',
        'IdDiagnostico' => 'integer',
    ];

    public function atencion()
    {
        return $this->belongsTo(Atencion::class, 'IdCuenta', 'IdCuentaAtencion')->withDefault();
    }

    public function detalles()
    {
        return $this->hasMany(SolicitudProcedimiento::class, 'IdSolicitudProcedimientoCab', 'IdSolicitudProcedimientoCab');
    }

    public function estado()
    {
        return $this->belongsTo(SolicitudProcedimientoCabEstado::class, 'IdEstado', 'IdEstado')->withDefault();
    }

    public function evolucion()
    {
        return $this->belongsTo(SolicitudProcedimientoCabEvolucion::class, 'IdEvolucion', 'IdEvolucion')->withDefault();
    }
}
