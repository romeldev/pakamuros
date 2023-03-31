<?php

namespace App\SIGH\Models\Caja;

use App\Models\ModelSIGH;
use App\SIGH\Models\Facturacion\OrdenServicioPago;

class ComprobantePago extends ModelSIGH
{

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
        'fact_doc_id'
    ];

    protected $casts = [
        'IdTipoComprobante' => 'integer',
        'IdCuentaAtencion' => 'integer',
        'IdEstadoComprobante' => 'integer',
        'IdGestionCaja' => 'integer',
        'IdTipoPago' => 'integer',
        'IdTipoOrden' => 'integer',
        'IdPaciente' => 'integer',
        'IdCajero' => 'integer',
        'idTurno' => 'integer',
        'idCaja' => 'integer',
        'idFormaPago' => 'integer',
        'idFarmacia' => 'integer',
        'idTipoFinanciamiento' => 'integer',
        'FechaCobranza' => 'date',
    ];

    public function scopeWhereSeries($query, array $series)
    {
        return $query->whereIn('NroSerie', $series);
    }

    public function scopeWhereNroDocumento($query, int $numero)
    {
        $numero = str_pad($numero, 6, '0', STR_PAD_LEFT);
        return $query->where('NroDocumento', $numero);
    }

    public function setNroDocumentoAttribute($value)
    {
        $this->attributes['NroDocumento'] = str_pad($value, 6, '0', STR_PAD_LEFT);
    }

    public function ordenServicioPago()
    {
        return $this->hasOne(OrdenServicioPago::class, 'idComprobantePago', 'IdComprobantePago');
    }
}
