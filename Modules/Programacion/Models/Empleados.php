<?php

namespace Modules\Programacion\Models;
use App\Models\ModelSISRRHH;


class Empleados extends ModelSISRRHH
{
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

    protected $casts = [
        'idTipoDocumento' => 'integer'
    ];


    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->IdEmpleado,
                'text'  => $item->ApellidosNombres,
            ];
        });
    }
    public function getApellidosNombresAttribute()
    {
        return trim(implode(" ", [$this->ApellidoPaterno, $this->ApellidoMaterno,  $this->Nombres]));
    }

    
        
}
