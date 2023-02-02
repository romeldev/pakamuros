<?php

namespace Modules\Emergencia\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class EstanciaResource extends JsonResource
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
            'IdEstanciaHospitalaria' => $this->IdEstanciaHospitalaria,
            'IdEstancia' => $this->IdEstancia,
            'Secuencia' => $this->Secuencia,
            'FechaOcupacion' => $this->FechaOcupacion,
            'HoraOcupacion' => $this->HoraOcupacion,
            'FechaDesocupacion' => $this->FechaDesocupacion,
            'HoraDesocupacion' => $this->HoraDesocupacion,
            'IdServicio' => $this->IdServicio,
            'IdCama' => $this->IdCama,
            'DiasEstancia' => $this->DiasEstancia,
            'IdFacturacionServicio' => $this->IdFacturacionServicio,
            'IdAtencion' => $this->IdAtencion,
            'LlegoAlServicio' => $this->LlegoAlServicio,
            'idProducto' => $this->idProducto,
            'IdDiagnostico' => $this->IdDiagnostico,
            'IdUsuarioAuditoria' => $this->IdUsuarioAuditoria,

            'IdMedicoEnvia' => $this->IdMedicoEnvia,
            'IdMedicoRecibe' => $this->IdMedicoRecibe,

            'MedicoRecibe' => $this->medicoRecibe->empleado->ApellidosNombres,
            'MedicoEnvia' => $this->medicoEnvia->empleado->ApellidosNombres,

            // RELACIONES
            'FechaHoraOcupacion' => $this->FechaHoraOcupacion,
            'Servicio' => $this->servicio->Nombre,
            'Diagnostico' => $this->diagnostico->Descripcion,
            'CodigoDiagnostico' => $this->diagnostico->CodigoCIE10,
            'EsObservacionEmergencia' => $this->servicio->EsObservacionEmergencia,

            'IdEspecialidad' => $this->servicio->IdEspecialidad,
            'IdTipoServicio' => $this->servicio->IdTipoServicio,

            'Cama' => $this->cama->IdCama==null? null: [
                'IdCama' => $this->cama->IdCama,
                'Codigo' => $this->cama->Codigo,
                'IdServicioPropietario' => $this->cama->IdCama,
                'TiposCama' => $this->cama->tipoCama->Descripcion,
                'EstadoCama' => $this->estadoCama,
            ],

            'Cama2' => $this->cama,
        ];
    }
}
