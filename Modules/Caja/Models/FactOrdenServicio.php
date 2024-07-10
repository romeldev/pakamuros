<?php

namespace Modules\Caja\Models;

use App\Models\Atencion;
use App\Models\ModelSIGH;
use App\Models\Paciente;
use App\Models\Servicio;
use App\SIGH\Models\Facturacion\FactServicioPago;
use App\SIGH\Models\Facturacion\PuntoCarga;

class FactOrdenServicio extends ModelSIGH
{
    protected $table        = "FactOrdenServicio";
    protected $primaryKey   = "IdOrden";
    public $timestamps      = false;
    protected $dates        = ["FechaDespacho", "fechaCreacion"];


    protected $casts = [
        'FechaCreacion' => 'date',
        'FechaDespacho' => 'date',
        'FechaHoraRealizaCpt' => 'dateTime',
        'IdPuntoCarga' => 'integer',
        'IdPaciente' => 'integer',
        'IdCuentaAtencion' => 'integer',
        'IdServicioPaciente' => 'integer',
        'idTipoFinanciamiento' => 'integer',
        'idFuenteFinanciamiento' => 'integer',
        'IdUsuario' => 'integer',
        'IdUsuarioDespacho' => 'integer',
        'IdEstadoFacturacion' => 'integer',
    ];

    public function scopePendientePago($query)
    {
        return $query->whereHas('servicioPago', function ($q) {
            $q
                ->whereNull('idComprobantePago')
                ->where(function ($q) {
                    $q->whereIn('IdEstadoFacturacion', [3, 6, 9, 15, 16]);
                    // ->orWhere('IdEstadoFacturacion', 16);
                });
        });
    }

    public function getPorPagarAttribute()
    {
        return $this->IdEstadoFacturacion == 3
            || $this->IdEstadoFacturacion == 6
            || $this->IdEstadoFacturacion == 9
            || $this->IdEstadoFacturacion == 15;
    }

    public function getTotalPendientePagoAttribute()
    {
        return $this->servicioPago->pagos->sum('Total');
    }

    public function paciente()
    {
        return $this->belongsTo(Paciente::class, 'IdPaciente', 'IdPaciente');
    }

    public function puntoCarga()
    {
        return $this->belongsTo(PuntoCarga::class, 'IdPuntoCarga', 'IdPuntoCarga');
    }

    public function servicioPago()
    {
        return $this->hasOne(FactOrdenServicioPago::class, 'idOrden', 'IdOrden');
    }

    public function servicio()
    {
        return $this->belongsTo(Servicio::class, 'IdServicioPaciente', 'IdServicio');
    }

    public function atencion()
    {
        return $this->belongsTo(Atencion::class, 'IdCuentaAtencion', 'IdCuentaAtencion');
    }

    public function estadoFact()
    {
        return $this->belongsTo(EstadoFacturacion::class, 'IdEstadoFacturacion', 'IdEstadoFacturacion');
    }
}
