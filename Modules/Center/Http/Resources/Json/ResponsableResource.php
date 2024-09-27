<?php

namespace Modules\Center\Http\Resources\Json;

use Illuminate\Http\Resources\Json\JsonResource;

class ResponsableResource extends JsonResource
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
            'tipo_documento_id' => $this->idTipoDocumento,
            'numero_documento' => $this->NroDocumento,
            'apellido_paterno' => $this->ApellidoPaterno,
            'apellido_materno' => $this->ApellidoMaterno,
            'nombres' => $this->Nombres,
            'fecha_nacimiento' => $this->FechaNacimiento? $this->FechaNacimiento->format('Y-m-d') : null,
            'tipo_sexo_id' => $this->IdTipoSexo,
            'colegiatura' => $this->Medico->Colegiatura,
            'rne' => $this->Medico->rne,
            'telefono' => $this->telefono,
            'correo' => $this->correo,
        ];
    }
}
