<?php

namespace Modules\Laboratorio\Http\Resources\v1;

use Illuminate\Http\Resources\Json\JsonResource;

class PruebaPlantillaShowResource extends JsonResource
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
            "IdPrueba" => $this->IdPrueba,
            "Descripcion" => $this->Descripcion,
            "Metodo" => $this->Metodo,
            "Medida" => $this->Medida,
            "Orden" => $this->Orden,
            "TieneValorReferencial" => $this->TieneValorReferencial,
            "TipoValorReferencial" => $this->TipoValorReferencial,
            "MinimoValorReferencial" => $this->MinimoValorReferencial,
            "MaximoValorReferencial" => $this->MaximoValorReferencial,
            "TipoCampo" => $this->TipoCampo,
            'TipoCampoText' => $this->TipoCampoText,
            "DatosCombo" => $this->DatosCombo,
            "ClaveP" => $this->clave_p,
            "TieneValRefDet" => $this->tiene_val_ref_det,
            "ValRefDet" => $this->val_ref_det,
            'ClaveInterfazado' => $this->ClaveInterfazado,
            'CodigoInterno' => $this->CodigoInterno,
        ];
    }
}
