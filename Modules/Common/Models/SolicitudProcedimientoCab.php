<?php

namespace Modules\Common\Models;

use App\Models\ModelSIGH;
use App\SIGH\Models\Common\Atencion;
use Carbon\Carbon;

class SolicitudProcedimientoCab extends ModelSIGH {

    public $timestamps = true;
    protected $table = 'SolicitudProcedimientosCab';
    protected $primaryKey = 'IdSolicitudProcedimientoCab';
    const CREATED_AT = 'FechaRegistro';
    const UPDATED_AT = 'FechaModificacion';

    protected $fillable = [
        'Fecha',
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
        'IdPaciente' => 'integer',
        'IdUsuario' => 'integer',
        'Fecha' => 'datetime',
        'FechaRegistro' => 'datetime',
        'FechaModificacion' => 'datetime',
        'IdEstado' => 'integer',
        'IdEvolucion' => 'integer',
    ];

    public function atencion()
    {
        return $this->belongsTo(Atencion::class, 'IdCuenta', 'IdCuentaAtencion')->withDefault();
    }

    public function detalles()
    {
        return $this->hasMany(SolicitudProcedimiento::class, 'IdCab', 'IdSolicitudProcedimientoCab');
    }

    public function estado()
    {
        return $this->belongsTo(SolicitudProcedimientoCabEstado::class, 'IdEstado', 'IdEstado')->withDefault();
    }

    public function evolucion()
    {
        return $this->belongsTo(SolicitudProcedimientoCabEvolucion::class, 'IdEvolucion', 'IdEvolucion')->withDefault();
    }

    public function saveData($data)
    {
        $cuenta = Atencion::where('IdCuentaAtencion', $data['IdCuenta'])->first();
        $this->Fecha = Carbon::parse($data['Fecha'])->format('Y-m-d H:i:s');
        $this->IdEstado = $data['IdEstado'];
        $this->IdEvolucion = $data['IdEvolucion'];
        $this->Indicaciones = $data['Indicaciones'];
        $this->IdCuenta = $data['IdCuenta'];
        $this->IdPaciente = $cuenta->IdPaciente;
        if (!isset($this->IdSolicitudProcedimientoCab)) {
            $this->IdUsuario = auth()->id();
        }
        $this->save();
        $items = collect($data['Detalles'])->map(function ($detalle) {
            return new SolicitudProcedimiento([
                'IdCuenta' => $detalle['IdCuenta'],
                'IdProducto' => $detalle['IdProducto'],
                'Cantidad' => $detalle['Cantidad'],
                'Observacion' => $detalle['Observacion'],
                'FechaRegistro' => now(),
                'IdUsuario' => auth()->id(),
                'Estado' => 1,
                'IdDiagnostico' => $detalle['IdDiagnostico'],
            ]);
        });
        $this->detalles()->delete();
        $this->detalles()->saveMany($items);
        return $this;
    }
}
