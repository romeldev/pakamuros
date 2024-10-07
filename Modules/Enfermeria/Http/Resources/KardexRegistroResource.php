<?php

namespace Modules\Enfermeria\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class KardexRegistroResource extends JsonResource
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
            'IdRegistro' => $this->IdRegistro,
            'IdKardex' => $this->IdKardex,
            'Edad' => $this->Edad,
            'IdTipoEdad' => $this->IdTipoEdad,
            'TipoEdad' => $this->tipoEdad->Descripcion,
            'Peso' => $this->Peso,
            'IdFuenteFinanciamiento' => $this->IdFuenteFinanciamiento,
            'FuenteFinanciamiento' => $this->fuenteFinanciamiento->Descripcion,
            'IdTipoFinanciamiento' => $this->IdTipoFinanciamiento,
            'TipoFinanciamiento' => $this->tipoFinanciamiento->Descripcion,
            'CodigoAsegurado' => $this->CodigoAsegurado,
            'Diagnosticos' => $this->Diagnosticos,
            'IdGradoDependencia' => $this->IdGradoDependencia,
            'GradoDependencia' => $this->gradoDependencia->Descripcion,
            'Dieta' => $this->Dieta,
        ];
    }
}
