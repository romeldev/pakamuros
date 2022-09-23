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

    public static function InsertarPrioridadParticular()
    {
        dd('FactOrdenServicio.php InsertarPrioridadParticular');
    }
    public static function InsertarPrioridad()
    {
        dd('FactOrdenServicio.php InsertarPrioridad');
    }

}