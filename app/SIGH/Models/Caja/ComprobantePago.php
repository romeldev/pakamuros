<?php

namespace App\SIGH\Models\Caja;

use App\Models\ModelSIGH;
use App\SIGH\Models\Facturacion\OrdenServicioPago;

class ComprobantePago extends ModelSIGH {

    protected $table = 'CajaComprobantesPago';

    protected $primaryKey = 'IdComprobantePago';

    protected $fillable = [
        'NroSerie',
        'NroDocumento',
        'RazonSocial',
        'RUC',
        'SubTotal',
        'IGV',
        'Total',
        'FechaCobranza',
        'TipoCambio',
        'Observaciones',
        'IdTipoComprobante',
        'IdCuentaAtencion',
        'IdEstadoComprobante',
        'IdGestionCaja',
        'IdTipoPago',
        'IdTipoOrden',
        'Dctos',
        'IdPaciente',
        'IdCajero',
        'idTurno',
        'idCaja',
        'idFormaPago',
        'idFarmacia',
        'Exoneraciones',
        'Adelantos',
        'idTipoFinanciamiento',
        'estadofacturador',
    ];

    protected $casts = [
        'IdTipoComprobante' => 'integer',
        'IdCuentaAtencion' => 'integer',
        'IdEstadoComprobante' => 'integer',
        'IdGestionCaja' => 'integer',
        'IdTipoPago' => 'integer',
        'IdTipoOrden' => 'integer',
        'IdPaciente' => 'integer',
        'IdCajero'=> 'integer',
        'idTurno'=> 'integer',
        'idCaja'=> 'integer',
        'idFormaPago' => 'integer',
        'idFarmacia' => 'integer',
        'idTipoFinanciamiento' => 'integer',
    ];

    public function ordenServicioPago()
    {
        return $this->hasOne(OrdenServicioPago::class, 'idComprobantePago', 'IdComprobantePago');
    }
}
