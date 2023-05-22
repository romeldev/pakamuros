<?php

namespace Modules\Hospitalizacion\Entities;

use Illuminate\Database\Eloquent\Model;

class Empleado extends Model
{
    protected $connection = 'sqlsrv_sigh';
    protected $table = "Empleados";
    public $timestamps = false;
    protected $primaryKey = "IdEmpleado";
    public $incrementing = true;
    protected $fillable = [
        "IdEmpleado",
        "ApellidoPaterno",
        "ApellidoMaterno",
        "Nombres",
        "IdCondicionTrabajo",
        "IdTipoEmpleado",
        "DNI",
        "CodigoPlanilla",
        "FechaIngreso",
        "FechaAlta",
        "Usuario",
        "Clave",
        "loginEstado",
        "loginPC",
        "FechaNacimiento",
        "idTipoDestacado",
        "IdEstablecimientoExterno",
        "HisCodigoDigitador",
        "ReniecAutorizado",
        "idTipoDocumento",
        "idSupervisor",
        "esActivo",
        "AccedeVWeb",
        "ClaveVWeb",
        "session_id",
        "password",
        "key_fact",
    ];

    public function medico()
    {
        return $this->hasOne(Medico::class, 'IdEmpleado', 'IdEmpleado');
    }



}
