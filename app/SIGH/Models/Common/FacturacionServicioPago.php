<?php

namespace App\SIGH\SIGHModels\Common;

use App\Models\ModelSIGH;

class FacturacionServicioPago extends ModelSIGH {

    protected $table = 'FacturacionServicioPagos';
    protected $primaryKey = 'no_id'; //tiene llave compuesta no usar find()

    protected $fillable = [
        'idOrdenPago',  //PK
        'idProducto',   //PK
        'Cantidad',
        'Precio',
        'Total',
    ];

    public function insertar()
    {
        $data = [
            'idOrdenPago' => $this->idOrdenPago,
            'idProducto' => $this->idProducto,
            'Cantidad' => $this->Cantidad,
            'Precio' => $this->Precio,
            'Total' => $this->Total,
        ];

        $facturacionServicioPago = FacturacionServicioPago::create($data);
        return $facturacionServicioPago;
    }
}
