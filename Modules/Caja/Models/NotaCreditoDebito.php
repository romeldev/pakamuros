<?php

namespace Modules\Caja\Models;

use App\Models\ModelSIGH;

class NotaCreditoDebito extends ModelSIGH
{
    protected $table        = 'NotaCreditoDebito';
    protected $primaryKey   = 'IdNota';

    protected $fillable     = [
        'IdComprobantePago',
        'IdTipoNota',
        'NroSerie',
        'NroDocumento',
        'RazonSocial',
        'RUC',
        'SubTotal',
        'IGV',
        'Total',
        'IdUsuarioAutoriza',
        'FechaAprueba',
        'TipoCambio',
        'Observaciones',
        'IdEstadoNota',
        'FechaPagado',
        'IdGestionCaja',
        'IdPaciente',
        'IdCajero',
        'idTurno',
        'idCaja',
        'idFarmacia',
        'idMotivo',
        'Direccion',
        'TipoAnulacion',
        'EstadoFacturadorNC',
    ];

    protected $casts = [
        'IdComprobantePago' => 'integer',
        'IdTipoNota' => 'integer',
        'SubTotal' => 'float',
        'IGV' => 'float',
        'Total' => 'float',
        'IdUsuarioAutoriza' => 'integer',
        'FechaAprueba' => 'datetime',
        'TipoCambio' => 'float',
        'IdEstadoNota' => 'integer',
        'FechaPagado' => 'datetime',
        'IdGestionCaja' => 'integer',
        'IdPaciente' => 'integer',
        'IdCajero' => 'integer',
        'idTurno' => 'integer',
        'idCaja' => 'integer',
        'idFarmacia' => 'integer',
        'idMotivo' => 'integer',
        'TipoAnulacion' => 'integer'
    ];

    public function estado()
    {
        return $this->belongsTo(NotaCreditoDebitoEstado::class, 'IdEstadoNota', 'IdEstado');
    }

    public function motivo()
    {
        return $this->belongsTo(NotaCreditoDebitoMotivo::class, 'idMotivo', 'IdMotivo');
    }

    public function tipo()
    {
        return $this->belongsTo(NotaCreditoDebitoTipoNota::class, 'IdTipoNota', 'IdTipoNota');
    }

}
