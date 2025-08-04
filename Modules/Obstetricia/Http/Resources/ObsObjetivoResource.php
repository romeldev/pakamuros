<?php

namespace Modules\Obstetricia\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class ObsObjetivoResource extends JsonResource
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

            'IdNota' => $this->IdNota,
            'EstadoGeneral' => $this->EstadoGeneral,
            'PielMucosas'  => $this->PielMucosas,
            'Mamas'  => $this->Mamas,
            'Abdomen'  => $this->Abdomen,
            'AlturaUterina'  => $this->AlturaUterina,
            'IdGradoEncajamiento'  => $this->IdGradoEncajamiento,
            'PF'  => $this->PF,
            'SPP'  => $this->SPP,
            'FCF'  => $this->FCF,
            'MF'  => $this->MF,
            'TonoUterino'  => $this->TonoUterino,
            'DU'  => $this->DU,
            'GenitalesExternos'  => $this->GenitalesExternos,
            'Vagina'  => $this->Vagina,
            'Cervix'  => $this->Cervix,
            'Tamaño'  => $this->Tamaño,
            'Posicion'  => $this->Posicion, 
            'Orificios'  => $this->Orificios,
            'Consistencia'  => $this->Consistencia,
            'Dilatacion'  => $this->Dilatacion,
            'Borramiento'  => $this->Borramiento,
            'AlturaP'  => $this->AlturaP,
            'MembranasO'  => $this->MembranasO,
            'VariedadP'  => $this->VariedadP,
            'PerdidaTM'  => $this->PerdidaTM,
            'PerdidaSV'  => $this->PerdidaSV,
            'ProlapsoCU'  => $this->ProlapsoCU,
            'IdLiquido'  => $this->IdLiquido,
            'Color'  => $this->Color,
            'IdOlor'  => $this->IdOlor,
            'IdExtremidades'  => $this->IdExtremidades,
            'Edema'  => $this->Edema,
            'Utero'  => $this->Utero,
            'HeridaOperatoria'  => $this->HeridaOperatoria,
            'Observaciones'  => $this->Observaciones,
            'CondicionMaterna'  => $this->CondicionMaterna,
            'IdPosicion'  => $this->IdPosicion,
            'IdOrificios'  => $this->IdOrificios,
            'IdConsistencia'  => $this->IdConsistencia,
            'IdMembrana'  => $this->IdMembrana, 
          //  'Spp' => $this->fetos->Spp?? '',
            'Spp' => $this->fetos->pluck('Spp')->all(),
            'fetos' => obsFetoResource::collection($this->whenLoaded('fetos')),


        ];
    }
}
