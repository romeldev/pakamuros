<?php

namespace App\Models\Facturacion;
use Illuminate\Database\Eloquent\Model;

class Proveedor extends Model
{
    protected $connection   = "sqlsrv_sigh";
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
