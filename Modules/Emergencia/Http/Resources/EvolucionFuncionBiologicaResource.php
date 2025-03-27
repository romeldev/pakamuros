<?php

namespace Modules\Emergencia\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class EvolucionFuncionBiologicaResource extends JsonResource
{

    public function toArray($request)
    {
        return [
            'Id' => $this->Id,
            'IdEvolucion' => $this->IdEvolucion,
            'IdFuncionBiologica' => $this->IdFuncionBiologica,
            'FuncionBiologica' => $this->FuncionBiologica->Descripcion,
            'IdFbValor' => $this->IdFbValor,
            'Categoria' => optional($this->FbValor->Categoria)->Descripcion,
            'Resultado' => $this->Resultado,
        ];
    }
}
