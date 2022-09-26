<?php

namespace App\SIGH\SIGHCommon;

class FactOrdenServicioPago extends ModelSIGH {

    protected $table = 'FactOrdenServicioPagos';
    protected $primaryKey = 'idOrdenPago';

    protected $fillable = [
        'idOrdenPago',
        'idComprobantePago',
        'idOrden',
        'ImporteExonerado',
        'FechaCreacion',
        'IdUsuario',
        'IdEstadoFacturacion',
        'idUsuarioExonera',
    ];

    protected $casts = [
        'FechaCreacion' => 'datetime',
    ];

    public function insertar()
    {
        $data = [
            'idComprobantePago' => $this->idComprobantePago,
            'idOrden' => $this->idOrden,
            'FechaCreacion' => $this->FechaCreacion,
            'IdUsuario' => $this->IdUsuario,
            'IdEstadoFacturacion' => $this->IdEstadoFacturacion,
            'ImporteExonerado' => $this->ImporteExonerado,
        ];

        $factOrdenServicioPago = FactOrdenServicioPago::create($data);
        // dd($factOrdenServicioPago->toArray());
        return $factOrdenServicioPago;
    }
}