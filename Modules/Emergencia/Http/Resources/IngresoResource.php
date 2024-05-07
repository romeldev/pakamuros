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
            'IdAtencion' => $this->IdAtencion,
            'IdCuenta' => $this->Triaje->Atencion->IdCuenta,

            'FechaRegistro' => $this->FechaRegistro,

            'ApellidosNombres' => $this->ApellidosNombres,
            'EdadDescripcion' => $this->EdadDescripcion,
            // RELACIONES
            'TipoSexo' => $this->TipoSexo->Descripcion,
            'DocIdentidad' => $this->DocIdentidad->Descripcion,
            'ServicioTriaje' => $this->ServicioTriaje->Nombre,
            'IdSigno' => $this->SignosVitales->IdSigno,
            'IdTriaje' => $this->Triaje->IdTriaje,
            'IdAtencion' => $this->Triaje->IdAtencion,

            'Filiacion' => $this->SisFiliacion->idSiasis? new ConsultaFiliacionSisResource($this->sisFiliacion): (object)[],

            'TriajeServicio' => $this->Triaje->Servicio->Nombre,
            'TriajeTipoAtencion' => $this->Triaje->TipoAtencion,
            'TriajeTipoAtencionText' => $this->Triaje->TipoAtencionText,
        ];
    }
}
