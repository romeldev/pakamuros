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
        $this->load([
            'Estancia.Servicio',
            'Estancia.MedicoRecibe.Empleado',
            'Servicio',
            'Medico.Empleado',
        ]);

        return [
            'IdInterconsulta' => $this->IdInterconsulta,
            'Estado' => $this->Estado,
            'IdAtencion' => $this->IdAtencion,
            'IdEstancia' => $this->IdEstancia,
            'IdServicio' => $this->IdServicio,
            'IdMedico' => $this->IdMedico,
            'MotivoSolicitud' => $this->MotivoSolicitud,
            'MotivoRespuesta' => $this->MotivoRespuesta,
            'FechaSolicitud' => $this->FechaSolicitud,
            'FechaRespuesta' => $this->FechaRespuesta,
            'Consulta' => $this->Consulta,

            'EstadoItem' => $this->EstadoItem,

            // RELACIONES
            'Estancia' => $this->Estancia,
            'Servicio' => $this->Servicio->Nombre,
            'Medico' => $this->Medico->Empleado->ApellidosNombres,

            'ServicioSolicitante' => $this->Estancia->Servicio->Nombre,
            'MedicoSolicitante' => $this->Estancia->MedicoRecibe->Empleado->ApellidosNombres,
        ];
    }
}
