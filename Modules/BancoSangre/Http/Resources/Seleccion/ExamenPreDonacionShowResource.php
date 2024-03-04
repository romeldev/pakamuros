<?php

namespace Modules\BancoSangre\Http\Resources\Seleccion;

use Illuminate\Http\Resources\Json\JsonResource;

class ExamenPreDonacionShowResource extends JsonResource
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
            'id'                    => $this->id,
            'GrupoSanguineo'        => $this->grupo_sanguineo,
            'SolicitudId'           => $this->solicitud_id,
            'TomoPruebaId'          => $this->tomo_prueba_id,
            'ValidoPruebaId'        => $this->valido_prueba_id,
            'FactorRh'              => $this->factor_rh,
            'Titulacion'            => $this->titulacion,
            'Score'                 => $this->score,
            'Hemoglobina'           => $this->hemoglobina,
            'Hematocrito'           => $this->hematocrito,
            'FenotipoId'            => $this->fenotipo_id,
            'Plaquetas'             => $this->plaquetas,
            'AccesVenosoId'         => $this->AccesVenosoId,
            'Diferido'              => $this->Diferido,
            'MotivoDiferido'        => $this->MotivoDiferido,
            'ExamenFisicoId'        => $this->solicitud->examenFisico->id ?? null,
        ];
    }
}
