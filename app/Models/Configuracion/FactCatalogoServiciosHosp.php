<?php

namespace App\Models\Configuracion;

use Illuminate\Database\Eloquent\Model;

class FactCatalogoServiciosHosp extends Model
{
    protected $connection   = "sqlsrv_sigh";
    protected $table        = "FactCatalogoServiciosHosp";
    public $incrementing    = true;
    public $timestamps      = false;
    protected $primaryKey   = "IdFinanciamientoCatalogo";
    protected $fillable     = [
        "IdFinanciamientoCatalogo",
        "PrecioUnitario",
        "IdProducto",
        "IdTipoFinanciamiento",
        "Activo",
        "SeUsaSinPrecio"
    ];
}
