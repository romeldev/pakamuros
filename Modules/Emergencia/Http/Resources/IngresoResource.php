<?php

namespace Modules\Emergencia\Http\Resources;

use App\Http\Resources\ConsultaFiliacionSisResource;
use Illuminate\Http\Resources\Json\JsonResource;

class IngresoResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
        $atencion = $this->Triaje->Atencion;
        $estancia = $atencion->EstanciaActual;

        return [
            'IdIngreso' => $this->IdIngreso,
            'IdServicioTriaje' => $this->IdServicioTriaje,
            'IdOrigenAtencion' => $this->IdOrigenAtencion,
            'IdSiaSis' => $this->IdSiaSis,
            'IdDocIdentidad' => $this->IdDocIdentidad,
            'NroDocumento' => $this->NroDocumento,
            'ApellidoPaterno' => $this->ApellidoPaterno,
            'ApellidoMaterno' => $this->ApellidoMaterno,
            'Nombres' => $this->Nombres,
            'IdTipoEdad' => $this->IdTipoEdad,
            'Edad' => $this->Edad,
            'IdTipoSexo' => $this->IdTipoSexo,
            'FechaNacimiento' => $this->FechaNacimiento,
            'Telefono' => $this->Telefono,
            'AcompanianteParentesco' => $this->AcompanianteParentesco,
            'AcompanianteNombre' => $this->AcompanianteNombre,
            'IdUsuario' => $this->IdUsuario,

            'FechaRegistro' => $this->FechaRegistro,

            'ApellidosNombres' => $this->ApellidosNombres,
            'EdadDescripcion' => $this->EdadDescripcion,
            // RELACIONES
            'TipoSexo' => $this->TipoSexo->Descripcion,
            'DocIdentidad' => $this->DocIdentidad->Descripcion,
            'ServicioTriaje' => $this->ServicioTriaje->Nombre,
            'IdSigno' => $this->SignosVitales->IdSigno,
            'IdTriaje' => $this->Triaje->IdTriaje,

            'Filiacion' => $this->SisFiliacion->idSiasis? new ConsultaFiliacionSisResource($this->sisFiliacion): (object)[],

            'IdTriajeServicio' => $this->Triaje->IdServicio,
            'TriajeServicio' => $this->Triaje->Servicio->Nombre,
            'TriajeTipoAtencion' => $this->Triaje->TipoAtencion,
            'TriajeTipoAtencionText' => $this->Triaje->TipoAtencionText,

            'IdCuenta' => $atencion->IdCuenta,
            'IdAtencion' => $atencion->IdAtencion,
            'IdEstadoCuenta' => $atencion->Cuenta->IdEstado,
            'IdEstanciaActual' => $estancia->IdEstancia,
            'IdServicioActual' => $estancia->IdServicio,
            'Recibido' => $estancia->Recibido,
            'ServicioActual' => $estancia->Servicio->Nombre,
            'IdMedicoRecibe' => $estancia->IdMedicoRecibe,
            'MedicoRecibe' => $estancia->MedicoRecibe->Empleado->ApellidosNombres,
        ];
    }
}
