<?php

namespace Modules\Common\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class FuenteFinanciamientoResource extends JsonResource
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
            'IdFuenteFinanciamiento'            => $this->IdFuenteFinanciamiento,
            'Descripcion'                       => $this->Descripcion,
            'IdTipoFinanciamiento'              => $this->IdTipoFinanciamiento,
            'idTipoConceptoFarmacia'            => $this->idTipoConceptoFarmacia,
            'UtilizadoEn'                       => $this->UtilizadoEn,
            'CodigoFuenteFinanciamientoSEM'     => $this->CodigoFuenteFinanciamientoSEM,
            'idAreaTramitaSeguros'              => $this->idAreaTramitaSeguros,
            'EsUsadoEnCaja'                     => $this->EsUsadoEnCaja,
            'CodigoHIS'                         => $this->CodigoHIS,
            'idTipoFinanciador'                 => $this->idTipoFinanciador,
            'codigo'                            => $this->codigo,
            'tipoFinanciador'                   => $this->tipoFinanciador,
            'tipoConceptoFarmacia'              => $this->tipoConceptoFarmacia,
            'areaTramitaSeguros'                => $this->areaTramitaSeguros,
            'tarifas'                           => $this->tarifas,
            //'esActivo'                          => $this->esActivo,
        ];
    }
}
