<?php

namespace App\SIGH\SIGHModels\Common;

use App\Models\ModelSIGH;
use App\SIGH\SIGHModels\Maestra\TipoEmpleado;

class Empleado extends ModelSIGH {

    protected $table = 'Empleados';
    protected $primaryKey = 'IdEmpleado';

    protected $fillable = [
        'ApellidoPaterno',
        'ApellidoMaterno',
        'Nombres',
        'IdCondicionTrabajo',
        'IdTipoEmpleado',
        'DNI',
        'CodigoPlanilla',
        'FechaIngreso',
        'FechaAlta',
        'Usuario',
        'Clave',
        'loginEstado',
        'loginPC',
        'FechaNacimiento',
        'idTipoDestacado',
        'IdEstablecimientoExterno',
        'HisCodigoDigitador',
        'ReniecAutorizado',
        'idTipoDocumento',
        'idSupervisor',
        'esActivo',
        'AccedeVWeb',
        'ClaveVWeb',
        'session_id',
        'password',
        'key_fact',
    ];

    public function getApellidosNombresAttribute()
    {
        return implode(" ", [$this->ApellidoPaterno, $this->ApellidoMaterno,  $this->Nombres]);
    }

    public function tipoEmpleado()
    {
        return $this->belongsTo(TipoEmpleado::class, 'IdTipoEmpleado', 'IdTipoEmpleado');
    }
}
