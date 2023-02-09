<?php

namespace Modules\Emergencia\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class ReporteAtencionIngresoResource extends JsonResource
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
            'IdAtencion' => $this->IdAtencion,
            'IdCuenta' => $this->IdCuenta,
            'IdServicioIngreso' => $this->IdServicioIngreso,
            'IdPaciente' => $this->IdPaciente,
            'IdTipoCondicionAlServicio' => $this->IdTipoCondicionAlServicio,
            'IdTipoCondicionALEstab' => $this->IdTipoCondicionALEstab,
            'FechaHoraIngreso' => $this->FechaHoraIngreso,

            // Relaciones,
            'ServicioIngreso' => $this->ServicioIngreso->Nombre,
            'FuenteFinanciamiento' => $this->FuenteFinanciamiento->Descripcion,
            'Paciente' => $this->Paciente->ApellidosNombres,
            'NroHistoriaClinica' => $this->Paciente->NroHistoriaClinica,
            'IdMovimientoHC' => $this->MovimientoHistoriaClinia->IdMovimiento,
            'TipoCondicionAlServicio' => $this->TipoCondicionAlServicio,
            'TipoCondicionALEstab' => $this->TipoCondicionALEstab,
        ];
    }
}
