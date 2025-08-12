<?php

namespace Modules\Farmacia\Models;

use App\Models\ModelSIGH;
use App\SIGH\Models\Common\CuentaAtencion;
use App\SIGH\Models\Common\Paciente;

class HojaDevolucion extends ModelSIGH
{
    protected $table        = "FarmHojaDevoluciones";
    protected $primaryKey   = 'IdDevolucion';
    public $timestamps = true;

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

    public function detalles()
    {
        return $this->hasMany(HojaDevolucionDetalle::class, 'IdDevolucion', 'IdDevolucion');
    }

    public function saveData($request)
    {
        $this->IdEstadoDevolucion   = $request['IdEstadoDevolucion'];
        $this->IdAlmacenOrigen      = $request['IdAlmacenOrigen'];
        $this->IdAlmacenDestino     = $request['IdAlmacenDestino'];
        $this->FechaDevolucion      = $request['FechaDevolucion'];
        $this->IdPaciente           = $request['IdPaciente'];
        $this->IdCuenta             = $request['IdCuenta'];
        $this->NroCama              = $request['NroCama'];
        $this->save();

        //insert or update detalles
        $detalles = $request['Detalles'] ?? [];
        foreach ($detalles as $detalle) {
            $detalleModel = HojaDevolucionDetalle::updateOrCreate(
                ['IdDevolucionDetalle' => $detalle['IdDevolucionDetalle'] ?? null],
                [
                    'IdDevolucion' => $this->IdDevolucion,
                    'MovNumero' => $detalle['MovNumero'],
                    'MovTipo' => $detalle['MovTipo'],
                    'DocumentoNumero' => $detalle['DocumentoNumero'],
                    'IdTipoFinanciamiento' => $detalle['IdTipoFinanciamiento'],
                    'IdFuenteFinanciamiento' => $detalle['IdFuenteFinanciamiento'],
                    'IdTipoSalidaBienInsumo' => $detalle['IdTipoSalidaBienInsumo'],
                    'IdProducto' => $detalle['IdProducto'],
                    'Cantidad' => $detalle['Cantidad'],
                    'FechaVencimiento' => $detalle['FechaVencimiento'],
                    'RegistroSanitario' => $detalle['RegistroSanitario'],
                    'Lote' => $detalle['Lote'],
                    'IdMotivoDevolucion' => $detalle['IdMotivoDevolucion'],
                ]
            );
            $detalleModel->save();
        }
        return $this;
    }

    public function anular()
    {
        if ($this->IdEstadoDevolucion != 1) {
            throw new \Exception("Solo se pueden anular las devoluciones en estado 'Pendiente'");
        }
        $this->IdEstadoDevolucion = 5;
        $this->save();
        return $this;
    }
}
