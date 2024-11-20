<?php

namespace Modules\Epidemio\Http\Resources\Diabetes;
use Illuminate\Http\Resources\Json\JsonResource;

class ComorbilidadShowResource extends JsonResource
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
            'IdComorbilidad' => $this->IdComorbilidad,
            'IdSeguimiento' => $this->IdSeguimiento,
            'HipertensionArt' => $this->HipertensionArt ?? 0,
            'Obesidad' => $this->Obesidad,
            'Dislipidemia' => $this->Dislipidemia,
            'Anemia' => $this->Anemia,
            'HigadoGraso' => $this->HigadoGraso,
            'EnfTiroidea' => $this->EnfTiroidea,
            'Tuberculosis' => $this->Tuberculosis,
            'Tabaquismo' => $this->Tabaquismo,
            'Cancer' => $this->Cancer,
            'OtroCancer' => $this->OtroCancer,
            'Otros' => $this->Otros ?? 0,
            'OtraComorbilidad' => $this->OtraComorbilidad,
        ];
    }
}
