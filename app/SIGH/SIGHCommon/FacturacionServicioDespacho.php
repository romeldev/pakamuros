<?php

namespace App\SIGH\SIGHCommon;

use App\Models\ModelSIGH;

class FacturacionServicioDespacho extends ModelSIGH {

    protected $table = 'FacturacionServicioDespacho';
    protected $primaryKey = 'id'; //tiene llave compuesta no usar find()

    protected $fillable = [
        'idOrden', //PK
        'IdProducto',//PK
        'Cantidad',
        'Precio',
        'Total',
        'labConfHIS',
        'GrupoHIS',
        'SubGrupoHIS',
    ];

    protected $casts = [
        'FechaCreacion' => 'datetime',
    ];

    public function insertar()
    {
        $data = [
            'idOrden' => $this->idOrden,
            'IdProducto' => $this->IdProducto,
            'Cantidad' => $this->Cantidad,
            'Precio' => $this->Precio,
            'Total' => $this->Total,
            'labConfHIS' => $this->labConfHIS,
            'GrupoHIS' => $this->GrupoHIS,
            'SubGrupoHIS' => $this->SubGrupoHIS,
        ];

        $facturacionServicioDespacho = FacturacionServicioDespacho::create($data);
        // dd('aki', $facturacionServicioDespacho->toArray());
        return $facturacionServicioDespacho;
    }
}