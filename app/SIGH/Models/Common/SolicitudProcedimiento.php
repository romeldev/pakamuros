<?php

namespace App\SIGH\SIGHModels\Common;

use App\Models\ModelSIGH;
use App\SIGH\SIGHModels\Maestra\CatalogoServicio;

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
