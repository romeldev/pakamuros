<?php

namespace App\SIGH\Models\Common;

use App\Models\ModelSIGH;

class OrdenServicio extends ModelSIGH {

    protected $table = 'FactOrdenServicio';

    protected $primaryKey = 'IdOrden';

    protected $fillable = [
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

    public function pago()
    {
        return $this->hasOne(OrdenServicioPago::class, 'idOrden', 'IdOrden');
    }

    public function despachos()
    {
        return $this->hasMany(FacturacionServicioDespacho::class, 'idOrden', 'IdOrden');
        // ->where('IdProducto', '4598') // para emergencia
    }

    public function factFinanciamientos()
    {
        return $this->hasMany(FacturacionServicioFinanciamiento::class, 'idOrden', 'IdOrden');
        // idOrden
        // idProducto
        // IdTipoFinanciamiento
    }

    // TODO: deprecated
    public function factOrdenServicioPago()
    {
        return $this->hasOne(FactOrdenServicioPago::class, 'idOrden', 'IdOrden');
    }

    // TODO: deprecated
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
