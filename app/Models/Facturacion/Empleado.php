<?php

namespace App\Models\Facturacion;

use Illuminate\Database\Eloquent\Model;

class Empleado extends Model
{
    protected $connection   = "sqlsrv_sigh";
    protected $table        = "Empleados";
    public $incrementing    = false;
    public $timestamps      = false;
    protected $primaryKey   = "IdEmpleado";

    protected $fillable     = [
        "IdEmpleado",
        "key_fact",
    ];

    public function getNombreCompletoAttribute()
    {
        return strtoupper($this->ApellidoPaterno.' '.$this->ApellidoMaterno.' '.$this->Nombres);
    }
}
