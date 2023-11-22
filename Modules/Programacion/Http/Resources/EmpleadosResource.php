<?php

namespace Modules\Programacion\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class EmpleadosResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request
     * @return array
     */
    public function toArray($request)
    {
        return [
            'IdEmpleado'=> $this->IdMedico,
            'ApellidoPaterno' => $this->ApellidoPaterno,
            'ApellidoMaterno' => $this->ApellidoMaterno,
            'Nombres' => $this->Nombres,
            'IdCondicionTrabajo' => $this->IdCondicionTrabajo,
            'IdTipoEmpleado' => $this->IdTipoEmpleado,
            'DNI' => $this->DNI,
            'CodigoPlanilla' => $this->CodigoPlanilla,
            'FechaIngreso' => $this->FechaIngreso,
            'FechaAlta' => $this->FechaAlta,
            'Usuario' => $this->Usuario,
            'Clave' => $this->Clave,
            'loginEstado' => $this->loginEstado,
            'loginPC' => $this->loginPC,
            'FechaNacimiento' => $this->FechaNacimiento,
            'idTipoDestacado' => $this->idTipoDestacado,
            'IdEstablecimientoExterno' => $this->IdEstablecimientoExterno,
            'HisCodigoDigitador' => $this->HisCodigoDigitador,
            'ReniecAutorizado' => $this->ReniecAutorizado,
            'idTipoDocumento' => $this->idTipoDocumento,
            'idSupervisor' => $this->idSupervisor,
            'esActivo' => $this->esActivo,
            'AccedeVWeb' => $this->AccedeVWeb,
            'ClaveVWeb' => $this->ClaveVWeb,
            'session_id' => $this->session_id,
            'password' => $this->password,
            'key_fact' => $this->key_fact,     
            'ApellidosNombres'=> $this->ApellidosNombres, 
        ];
    }
}
