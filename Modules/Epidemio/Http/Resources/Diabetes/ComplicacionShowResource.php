<?php

namespace Modules\Epidemio\Http\Resources\Diabetes;
use Illuminate\Http\Resources\Json\JsonResource;

class ComplicacionShowResource extends JsonResource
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
            'IdComplicacion' => $this->IdComplicacion,
            'IdSeguimiento' => $this->IdSeguimiento,
            'Evaluado' => $this->Evaluado ?? 2,
            'Neuropatia' => $this->Neuropatia,
            'NoProliferativa' => $this->NoProliferativa,
            'Proliferativa' => $this->Proliferativa,
            'SinAmputacion' => $this->SinAmputacion,
            'ConAmputacion' => $this->ConAmputacion,
            'Hipoglicemia' => $this->Hipoglicemia,
            'Nefropatia' => $this->Nefropatia,
            'EnfIsquemica' => $this->EnfIsquemica,
            'EnfCerebroVascular' => $this->EnfCerebroVascular,
            'EnfArterial' => $this->EnfArterial,
        ];
    }
}
