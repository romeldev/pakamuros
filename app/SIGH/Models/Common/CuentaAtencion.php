<?php

namespace App\SIGH\Models\Common;

use App\Models\ModelSIGH;
use App\SIGH\Models\Maestra\EstadoCuenta;
use Modules\Facturacion\Models\OrdenServicio;

class CuentaAtencion extends ModelSIGH {
    protected $table = 'FacturacionCuentasAtencion';

    protected $primaryKey = 'IdCuentaAtencion';

    protected $fillable = [
        'TotalPorPagar',
        'IdEstado',
        'TotalPagado',
        'TotalAsegurado',
        'TotalExonerado',
        'HoraCierre',
        'FechaCierre',
        'HoraApertura',
        'FechaApertura',
        'IdPaciente',
        'FechaCreacion',

        // (new)
        'IdUsuarioCrea',
        'IdUsuarioModifica',
        'FechaModificacion',
    ];

    protected $casts = [
        'IdEstado' => 'integer',
        'IdPaciente' => 'integer',
        'FechaApertura' => 'date',
        'FechaCierre' => 'date',
        'FechaCreacion' => 'datetime',
        'IdUsuarioCrea' => 'integer',
        'IdUsuarioModifica' => 'integer',
        'FechaModificacion' => 'datetime',
    ];

    const ESTADO_ALTA_MEDICA = 10;
    const ESTADO_ALTA_ADMIN = 14;

    public function estado()
    {
        return $this->belongsTo(EstadoCuenta::class, 'IdEstado', 'IdEstado')->withDefault();
    }

    public function orderServicioAdmisionEmergencia()
    {
        return $this->hasOne(OrdenServicio::class, 'IdCuentaAtencion', 'IdCuentaAtencion')
            ->where('IdPuntoCarga', 10)
            ->withDefault(['IdPuntoCarga' => 10]);
    }

    public function orderServicio()
    {
        return $this->hasOne(OrdenServicio::class, 'IdCuentaAtencion', 'IdCuentaAtencion');
    }

    public function usuarioCrea()
    {
        return $this->belongsTo(Empleado::class, 'IdUsuarioCrea', 'IdEmpleado')->withDefault();
    }

    public function usuarioModifica()
    {
        return $this->belongsTo(Empleado::class, 'IdUsuarioModifica', 'IdEmpleado')->withDefault();
    }

    public function atencion()
    {
        return $this->belongsTo(Atencion::class, 'IdCuentaAtencion', 'IdCuentaAtencion')->withDefault();
    }

    public function ordenesServicio()
    {
        return $this->hasMany(OrdenServicio::class, 'IdCuentaAtencion', 'IdCuentaAtencion');
    }


    public function getIdCuentaAttribute()
    {
        return $this->IdCuentaAtencion;
    }


    public function setIdCuentaAttribute($value)
    {
        $this->attributes['IdCuentaAtencion'] = $value;
    }
}
