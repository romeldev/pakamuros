<?php

namespace App\Models\Facturacion;

use App\Models\ModelSIGH;

class Proveedor extends ModelSIGH
{
    protected $table        = "Proveedores";
    public $incrementing    = false;
    public $timestamps      = false;
    protected $primaryKey   = "idProveedor";

    protected $fillable = [
        "idProveedor",
        "Ruc",
        "RazonSocial",
        "email",
        "direccion"
    ];
}
