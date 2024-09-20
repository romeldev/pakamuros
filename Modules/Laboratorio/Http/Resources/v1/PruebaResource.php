<?php

namespace Modules\Laboratorio\Http\Resources\v1;

use Illuminate\Http\Resources\Json\JsonResource;

class PruebaResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
        $plantilla = $this->Plantilla;
        return [
            "IdPrueba" => $this->IdPrueba,
            "Orden" => $this->Orden,
            "Descripcion" => $plantilla->Descripcion . (strlen($this->Medida) > 0 ? " (" . $this->Medida . ")" : ""),
            "Metodo" => $this->Metodo,
            "Medida" => $this->Medida,
            "EsPlantilla" => $this->EsPlantilla,
            "TieneValorReferencial" => $this->TieneValorReferencial,
            "TipoValorReferencial" => $this->TipoValorReferencial,
            "MinimoValorReferencial" => $this->MinimoValorReferencial,
            "MaximoValorReferencial" => $this->MaximoValorReferencial,
            "TipoCampo" => $this->TipoCampo,
            "DatosCombo" => $this->DatosCombo,
            "Resultado" => $this->Resultado,
            "IdExamen" => $this->IdExamen,
            "ClaveP" => $this->clave_p,
            "TieneValRefDet" => $this->tiene_val_ref_det,
            "ValRefDet" => $this->val_ref_det,
            "PreviosRes" => $this->previos_res,
            "InSync" => $this->in_sync,
            "Loading" => false,
            "Adicional" => $this->adicional,
            "IdPlantilla" => $this->IdPlantilla,
            "ParentValRefDet" => PruebaPlantillaShowResource::make($this->Plantilla),
        ];
        return parent::toArray($request);
    }
}
