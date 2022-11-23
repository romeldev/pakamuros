<?php

namespace Modules\Emergencia\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class EpisodioClinicoResource extends JsonResource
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
            'IdEpisodio' => $this->idEpisodio,
            'FechaApertura' => $this->episodio->FechaApertura,
            'FechaCierre' => $this->episodio->FechaCierre,
            'Servicio' => $this->atencion->servicioEgreso->Nombre,
            'FechaIngreso' => $this->atencion->FechaIngreso,
            'IdCuentaAtencion' => $this->atencion->IdCuentaAtencion,
            'IdPaciente' => $this->idPaciente,
            'IdAtencion' => $this->atencion->IdAtencion,
            'IdTipoServicio' => $this->atencion->IdTipoServicio,
            'TipoServicio' => $this->atencion->tipoServicio->Descripcion,
            'text' => 'Episodio #'.$this->idEpisodio,
        ];
    }
}
