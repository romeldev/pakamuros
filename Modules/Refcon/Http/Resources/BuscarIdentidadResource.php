<?php

namespace Modules\Refcon\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class BuscarIdentidadResource extends JsonResource
{

    public function toArray($request)
    {
        return [
            'IdEmpleado' => null,
            'CodigoDocumento' => (string) $this->IdDocIdentidad,
            'NroDocumento' => $this->NroDocumento,
            'ApellidoPaterno' => $this->ApellidoPaterno,
            'ApellidoMaterno' => $this->ApellidoMaterno,
            'Nombres' => $this->Nombres,
            'CodigoSexo' => $this->IdTipoSexo==1? 'M': ($this->IdTipoSexo==2? 'F': null),
            'FechaNacimiento' => $this->FechaNacimiento? $this->FechaNacimiento->format('Y-m-d') : null,
        ];
    }
}
