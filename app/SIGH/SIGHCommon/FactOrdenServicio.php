<?php

namespace App\SIGH\SIGHCommon;

class FactOrdenServicio extends ModelSIGH {

    protected $table = 'FactOrdenServicio';
    protected $primaryKey = 'IdOrden';

    protected $fillable = [
        'IdOrden',
        'IdPuntoCarga',
        'IdPaciente',
        'IdCuentaAtencion',
        'IdServicioPaciente',
        'idTipoFinanciamiento',
        'idFuenteFinanciamiento',
        'FechaCreacion',
        'IdUsuario',
        'FechaDespacho',
        'IdUsuarioDespacho',
        'IdEstadoFacturacion',
        'FechaHoraRealizaCpt',
    ];

    protected $casts = [
        'FechaCreacion' => 'datetime',
        'FechaDespacho' => 'datetime',
        'FechaHoraRealizaCpt' => 'datetime',
    ];

    public function insertar()
    {
        $data = [
            'IdPuntoCarga' => $this->IdPuntoCarga,
            'IdPaciente' => $this->IdPaciente,
            'IdCuentaAtencion' => $this->IdCuentaAtencion,
            'idTipoFinanciamiento' => $this->idTipoFinanciamiento,
            'FechaCreacion' => $this->FechaCreacion,
            'IdUsuario' => $this->IdUsuario,
            'IdEstadoFacturacion' => $this->IdEstadoFacturacion,
            'idFuenteFinanciamiento' => $this->idFuenteFinanciamiento,
            'FechaDespacho' => $this->FechaDespacho,
            'IdUsuarioDespacho' => $this->IdUsuarioDespacho,
            'IdServicioPaciente' => $this->IdServicioPaciente,
            'FechaHoraRealizaCpt' => $this->FechaHoraRealizaCpt,
        ];

        $factOrdenServicio = FactOrdenServicio::create($data);
        return $factOrdenServicio;
    }

    public static function InsertarPrioridadParticular()
    {
        dd('FactOrdenServicio.php InsertarPrioridadParticular');
    }
    public static function InsertarPrioridad()
    {
        dd('FactOrdenServicio.php InsertarPrioridad');
    }

}