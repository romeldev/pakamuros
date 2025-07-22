<?php

namespace Modules\Farmacia\Models;

use App\Models\ModelSIGH;
use App\SIGH\Models\Common\CuentaAtencion;
use App\SIGH\Models\Common\Paciente;
use Carbon\Carbon;

class Programa extends ModelSIGH
{
    protected $table        = "FarmHojaDevoluciones";
    protected $primaryKey   = 'IdDevolucion';

    protected $fillable = [
        'IdEstadoDevolucion',
        'IdAlmacenOrigen',
        'IdAlmacenDestino',
        'FechaDevolucion',
        'IdCuenta',
        'NroCama',
    ];

    protected $casts = [
        'IdEstadoDevolucion' => 'integer',
        'IdAlmacenOrigen' => 'integer',
        'IdAlmacenDestino' => 'integer',
        'FechaDevolucion' => 'datetime',
        'IdCuenta' => 'integer',
    ];

    public function cuenta()
    {
        return $this->belongsTo(CuentaAtencion::class, 'IdCuenta', 'IdCuentaAtencion');
    }

    public function paciente()
    {
        return $this->hasOneThrough(Paciente::class, CuentaAtencion::class, 'IdCuentaAtencion', 'IdPaciente', 'IdCuenta', 'IdPaciente');
    }

    public function origen()
    {
        return $this->hasOne(Almacen::class, 'idAlmacen', 'IdAlmacenOrigen');
    }

    public function destino()
    {
        return $this->hasOne(Almacen::class, 'idAlmacen', 'IdAlmacenDestino');
    }

    public function estado()
    {
        return $this->belongsTo(EstadoHojaDevolucion::class, 'IdEstadoDevolucion', 'IdEstadoDevolucion');
    }

    public function saveData($request)
    {
        $this->IdEstadoDevolucion = $request['IdEstadoDevolucion'];
        $this->IdAlmacenOrigen = $request['IdAlmacenOrigen'];
        $this->IdAlmacenDestino = $request['IdAlmacenDestino'];
        $this->FechaDevolucion = $request['FechaDevolucion'];
        $this->IdCuenta = $request['IdCuenta'];
        $this->NroCama = $request['NroCama'];
        $this->save();
        return $this;
    }

    public function anular($request)
    {
        $this->IdEstadoDevolucion = $request['IdEstadoDevolucion'];
        $this->save();
        return $this;
    }
}
