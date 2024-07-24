<?php

namespace Modules\Epidemio\Http\Resources\Diabetes;
use Illuminate\Http\Resources\Json\JsonResource;

class LaboratorioShowResource extends JsonResource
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
            'IdLab' => $this->IdLab,
            'IdSeguimiento' => $this->IdSeguimiento,
            'Glicemia' => $this->Glicemia,
            'GlicemiaPostPrandial' => $this->GlicemiaPostPrandial,
            'TTG' => $this->TTG,
            'HemoGlicolisada' => $this->HemoGlicolisada,
            'Microalbuminuria' => $this->Microalbuminuria,
            'Proteinuria' => $this->Proteinuria,
            'ColesterolLDL' => $this->ColesterolLDL,
            'ColesterolHDL' => $this->ColesterolHDL,
            'ColesterolTotal' => $this->ColesterolTotal,
            'Trigliceridos' => $this->Trigliceridos,
            'CreatininaSerica' => $this->CreatininaSerica,
            'IdEstadoCaso' => $this->IdEstadoCaso,
        ];
    }
}
