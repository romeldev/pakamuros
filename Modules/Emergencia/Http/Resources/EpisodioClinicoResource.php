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
            'IdPaciente' => $this->idPaciente,
            'IdEpisodio' => $this->idEpisodio,
            'IdAtencion' => $this->idAtencion,
            'FechaApertura' => $this->Episodio->FechaApertura,
            'FechaCierre' => $this->Episodio->FechaCierre,
            'FechaIngreso' => $this->Atencion->FechaIngreso,
            'IdCuenta' => $this->Atencion->IdCuentaAtencion,
            'IdTipoServicio' => $this->Atencion->IdTipoServicio,
            'Servicio' => $this->Atencion->ServicioEgreso? $this->atencion->ServicioEgreso->Nombre: null,
            'TipoServicio' => $this->Atencion->TipoServicio->Descripcion,
            'AtencionDiagnosticos' => $this->Atencion->AtencionDiagnosticos,
            // 'text' => 'Episodio #'.$this->idEpisodio,
        ];
    }
}
