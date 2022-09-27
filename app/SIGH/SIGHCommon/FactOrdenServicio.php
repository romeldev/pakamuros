<?php

namespace App\SIGH\SIGHCommon;

class FactOrdenServicio extends ModelSIGH {

    use \Awobaz\Compoships\Compoships;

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

    public function factOrdenServicioPago()
    {
        return $this->hasOne(FactOrdenServicioPago::class, 'idOrden', 'IdOrden');
    }

    public function facturacionServicioDespachos()
    {
        return $this->hasMany(FacturacionServicioDespacho::class, 'idOrden', 'IdOrden');
        // ->where('IdProducto', '4598') // para emergencia
    }

    public function facturacionServicioFinanciamiento()
    {
        return $this->hasMany(FacturacionServicioFinanciamiento::class, ['idOrden', 'IdTipoFinanciamiento'], ['IdOrden','idTipoFinanciamiento'] );
        // idOrden
        // idProducto
        // IdTipoFinanciamiento
    }

}