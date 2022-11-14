<?php

namespace App\SIGH\SIGHCommon;

use App\Models\ModelSIGH;
use App\SIGH\SIGHMaster\CatalogoServicio;

class SolicitudProcedimiento extends ModelSIGH {

    protected $table = 'SolicitudProcedimientos';

    protected $primaryKey = 'IdSolicitudProc';

    protected $fillable = [
        'IdCuenta',
        'IdProducto',
        'Cantidad',
        'Observación',
        'FechaRegistro',
        'IdUsuario',
        'Estado',
    ];

    protected $casts = [
        'IdCuenta' => 'integer',
        'IdProducto' => 'integer',
        'IdUsuario' => 'integer',
        'FechaRegistro' => 'datetime',
    ];

    public function producto()
    {
        return $this->belongsTo(CatalogoServicio::class, 'IdProducto', 'IdProducto');
    }
}
