<?php

namespace Modules\Caja\Models;

use App\Models\ModelSIGH;
use App\Models\Paciente;
use App\Models\Servicio;
use App\SIGH\Models\Facturacion\PuntoCarga;

class FactOrdenServicio extends ModelSIGH
{
    protected $table        = "FactOrdenServicio";
    protected $primaryKey   = "IdOrden";
    public $timestamps      = false;

    protected $casts = [
        'FechaCreacion' => 'dateTime',
        'FechaDespacho' => 'dateTime',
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
        return $query->whereHas('pagos', function ($q) {
            $q->whereNull('idComprobantePago')
                ->where(function ($q) {
                    $q->where('IdEstadoFacturacion', 1)
                        ->orWhere('IdEstadoFacturacion', 16);
                });
        });
    }

    public function scopeTotalPendientePago($query)
    {
        return $query->whereHas('pagos', function ($q) {
            $q->whereNull('idComprobantePago')
                ->where(function ($q) {
                    $q->where('IdEstadoFacturacion', 1)
                        ->orWhere('IdEstadoFacturacion', 16);
                });
        })->sum('Importe');
    }

    public function paciente()
    {
        return $this->belongsTo(Paciente::class, 'IdPaciente', 'IdPaciente');
    }

    public function puntoCarga()
    {
        return $this->belongsTo(PuntoCarga::class, 'IdPuntoCarga', 'IdPuntoCarga');
    }

    public function pagos()
    {
        return $this->hasMany(FactOrdenServicioPago::class, 'idOrden', 'IdOrden');
    }

    public function servicio()
    {
        return $this->belongsTo(Servicio::class, 'IdServicioPaciente', 'IdServicio');
    }
}
