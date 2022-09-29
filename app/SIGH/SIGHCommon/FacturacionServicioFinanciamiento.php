<?php

namespace App\SIGH\SIGHCommon;

use App\Models\ModelSIGH;

class FacturacionServicioFinanciamiento extends ModelSIGH {
    use \Awobaz\Compoships\Compoships;

    protected $table = 'FacturacionServicioFinanciamientos';
    protected $primaryKey = 'no_id'; //tiene llave compuesta no usar find()

    protected $fillable = [
        'idOrden',              //PK
        'idProducto',           //PK
        'IdTipoFinanciamiento', //PK
        'idFuenteFinanciamiento',
        'CantidadFinanciada',
        'PrecioFinanciado',
        'TotalFinanciado',
        'FechaAutoriza',
        'IdUsuarioAutoriza',
        'idEstadoFacturacion',
    ];

    protected $casts = [
        'FechaAutoriza' => 'datetime',
    ];

    public function insertar()
    {
        $data = [
            'idOrden' => $this->idOrden,
            'idProducto' => $this->idProducto,
            'IdTipoFinanciamiento' => $this->IdTipoFinanciamiento,
            'CantidadFinanciada' => $this->CantidadFinanciada,
            'PrecioFinanciado' => $this->PrecioFinanciado,
            'TotalFinanciado' => $this->TotalFinanciado,
            'FechaAutoriza' => $this->FechaAutoriza,
            'IdUsuarioAutoriza' => $this->IdUsuarioAutoriza,
            'IdFuenteFinanciamiento' => $this->IdFuenteFinanciamiento,
        ];

        $facturacionServicioFinanciamiento = FacturacionServicioFinanciamiento::create($data);
        return $facturacionServicioFinanciamiento;
        // exec AuditoriaAgregar @IdUsuarioAuditoria ,'A',@idOrden,'FacturacionServicioFinanciamientos'
    }
}