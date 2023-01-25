<?php

namespace App\Http\Resources\LabResources;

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
        $plantilla = $this->parentvalrefdet;
        return [
            "IdPrueba" => $this->IdPrueba,
            "Orden" => $this->Orden,
            "Descripcion" => $plantilla->Descripcion. (strlen($this->Medida) > 0 ? " (".$this->Medida.")" : ""),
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
            "clave_p" => $this->clave_p,
            "tiene_val_ref_det" => $this->tiene_val_ref_det,
            "val_ref_det" => $this->val_ref_det,
            "previos_res" => $this->previos_res,
            //"previos_res" => rtrim($this->getResulPrevios()," ") ,
            "in_sync" => $this->in_sync,
            "adicional" => $this->adicional,
            "parentvalrefdet" => $this->parentvalrefdet,
        ];
        return parent::toArray($request);
    }
}
