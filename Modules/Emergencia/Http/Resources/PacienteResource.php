<?php

namespace Modules\Emergencia\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class PacienteResource extends JsonResource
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
            'IdPaciente' => $this->IdPaciente,
            'FechaNacimiento' => $this->FechaNacimiento,
            'NroDocumento' => $this->NroDocumento,
            'NroHistoriaClinica' => $this->NroHistoriaClinica,
            'ApellidosNombres' => $this->ApellidosNombres,
            'IdDocIdentidad' => $this->IdDocIdentidad,
            'IdTipoNumeracion' => $this->IdTipoNumeracion,
            'IdTipoSexo' => $this->IdTipoSexo,
            
            // RELACIONES
            'DescripcionTipoNumeracion' => $this->TipoNumeracion->Descripcion,
            'DocIdentidad' => $this->DocIdentidad->Descripcion,
            'TipoSexo' => $this->Sexo->Descripcion,

            'IdTipoEdad' => $this->IdTipoEdad,
            'Edad' => $this->Edad,

            'NumeroHistoria' => $this->NumeroHistoria,
            'NumeroArchivo' => $this->NumeroArchivo,
            'Imagen' => $this->Imagen,
            'Telefono' => $this->Telefono,
            'Vinculos' => PacienteVinculoResource::collection($this->Vinculos),/*$this->Vinculos->map(function($item){
                return [
                    'IdVinculoRol' => $item->IdVinculoRol,
                    "IdParentesco" => $item->IdParentesco,
                    "IdTipoDoc" => $item->IdTipoDoc,
                    "NroDocumento" => $item->NroDocumento,
                    "ApellidoPaterno" => $item->ApellidoPaterno,
                    "ApellidoMaterno" => $item->ApellidoMaterno,
                    "Nombres" => $item->Nombre,
                    "Telefono" => $item->Telefono,
                    "Email" => $item->Email,
                    "IdDistrito" => $item->IdDistrito,
                    "Direccion" => $item->Direccion,
                    "Distrito" => $item->Distrito,
                    "Parentesco" => $item->parentesco->Descripcion,
                    "Rol" => $item->rol->Descripcion,
                    "ApellidosNombres" => $item->ApellidosNombres,
                ];
            }),*/
        ];
    }
}
