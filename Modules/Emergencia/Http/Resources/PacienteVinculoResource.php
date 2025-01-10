<?php

namespace Modules\Emergencia\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class PacienteVinculoResource extends JsonResource
{

    public function toArray($request)
    {
        return [
            'IdPacienteVinculo' => $this->IdPacienteVinculo,
            'IdVinculoRol' => $this->IdVinculoRol,
            "IdParentesco" => $this->IdParentesco,
            "IdTipoDoc" => $this->IdTipoDoc,
            "NroDocumento" => $this->NroDocumento,
            "ApellidoPaterno" => $this->ApellidoPaterno,
            "ApellidoMaterno" => $this->ApellidoMaterno,
            "Nombres" => $this->Nombres,
            "Telefono" => $this->Telefono,
            "Email" => $this->Email,
            "IdDistrito" => $this->IdDistrito,
            "Direccion" => $this->Direccion,
            "Distrito" => $this->Distrito,
            "Parentesco" => $this->parentesco->Descripcion,
            "Rol" => $this->rol->Descripcion,
            "ApellidosNombres" => $this->ApellidosNombres,
            "Activo" => $this->Activo,
        ];
    }
}
