<?php

namespace Modules\Emergencia\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class InterconsultaResource extends JsonResource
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
            'IdInterconsulta' => $this->IdInterconsulta,
            'IdAtencion' => $this->IdAtencion,
            'IdPaciente' => $this->IdPaciente,
            'Estado' => $this->Estado,
            'IdServicioS' => $this->IdServicioS,
            'IdEspecialidadS' => $this->IdEspecialidadS,
            'IdMedicoS' => $this->IdMedicoS,
            'ResumenS' => $this->ResumenS,
            'IdInterconsultaMotivo' => $this->IdInterconsultaMotivo,
            'FechaS' => $this->FechaS,
            'IdEspecialidadR' => $this->IdEspecialidadR,
            'IdMedicoR' => $this->IdMedicoR,
            'FechaR' => $this->FechaR,
            'ConsultaR' => $this->ConsultaR,

            // RELACIONES
            'EstadoItem' => $this->estadoItem,
            'ServicioS' => $this->servicioS->Nombre,
            'EspecialidadS' => $this->especialidadS->Nombre,
            'MedicoS' => $this->medicoS->empleado->ApellidosNombres,

            'EspecialidadR' => $this->especialidadR->Nombre,
            'InterconsultaMotivo' => $this->interconsultaMotivo->Descripcion,
        ];
    }
}
