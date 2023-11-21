<?php

namespace Modules\ConsultaExterna\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class GestanteControlResource extends JsonResource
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
            'IdControl' => $this->IdControl,
            'IdPeriodo' => $this->IdPeriodo,
            'IdAtencion' => $this->IdAtencion,
            'Numero' => $this->Numero,
            'FechaHoraControl' => $this->FechaHoraControl,
            'EgSem' => $this->EgSem,
            'EgDia' => $this->EgDia,
            'PesoMadre' => $this->PesoMadre,
            'Temperatura' => $this->Temperatura,
            'PresionArterial' => $this->PresionArterial,
            'PulsoMaterno' => $this->PulsoMaterno,
            'AlturaUterina' => $this->AlturaUterina,
            'Situacion' => $this->Situacion,
            'Prestacion' => $this->Prestacion,
            'Posicion' => $this->Posicion,
            'Fcf' => $this->Fcf,
            'MovFetal' => $this->MovFetal,
            'ProteinuriaCualitativa' => $this->ProteinuriaCualitativa,
            'Edema' => $this->Edema,
            'RefrejoOsteotendinoso' => $this->RefrejoOsteotendinoso,
            'ExamenPezon' => $this->ExamenPezon,
            'IndicFierroAcFolico' => $this->IndicFierroAcFolico,
            'ConsumoFe' => $this->ConsumoFe,
            'IndicCalcio' => $this->IndicCalcio,
            'IndicAcFolico' => $this->IndicAcFolico,
            'OrientConsej' => $this->OrientConsej,
            'Psicoprofilaxis' => $this->Psicoprofilaxis,
            'EgEcoControl' => $this->EgEcoControl,
            'PerfilBiofisico' => $this->PerfilBiofisico,
            'FechaCita' => $this->FechaCita,
            'VisitaDomiciliaria' => $this->VisitaDomiciliaria,
            'PlanParto' => $this->PlanParto,
            'Acompaniante' => $this->Acompaniante,
            'IdEstablecimiento' => $this->IdEstablecimiento,
            'IdResponsable' => $this->IdResponsable,
            'Observaciones' => $this->Observaciones,
        ];
    }
}
