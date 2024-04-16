<?php

namespace Modules\Refcon\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class ContrareferenciaResource extends JsonResource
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
            'IdSolicitud' => $this->IdSolicitud,
            'Numero' => $this->Numero,
            'IdEstado' => $this->IdEstado,
            'IdEstabOrigen' => $this->IdEstabOrigen,
            'IdEstabDestino' => $this->IdEstabDestino,
            'IdServicioOrigen' => $this->IdServicioOrigen,
            'IdServicioDestino' => $this->IdServicioDestino,
            'FechaHora' => $this->FechaHora->format('d/m/Y H:i'),
            'IdTipoAtencion' => $this->IdTipoAtencion,
            'IdTipoEnvio' => $this->IdTipoEnvio,
            'IdTipoRegistro' => $this->IdTipoRegistro,
            'IdEspecialidad' => $this->IdEspecialidad,
            'IdCondicionPaciente' => $this->IdCondicionPaciente,
            'IdMotivoReferencia' => $this->IdMotivoReferencia,
            'Notas' => $this->Notas,
            'DescServicioOrigen' => $this->DescServicioOrigen,
            'DescServicioDestino' => $this->DescServicioDestino,

            'EstabOrigen' => $this->EstabOrigen->Codigo.' - '.$this->EstabOrigen->Nombre,
            'EstabDestino' => $this->EstabDestino->Codigo.' - '.$this->EstabDestino->Nombre,
            'Especialidad' => $this->Especialidad->Descripcion,

            'Paciente' => $this->Paciente->ApellidosNombres,
            'NroHistoria' => $this->Paciente->NroHistoria,
            'IdEstado' => $this->IdEstado,
            'Estado' => $this->EstadoReferencia,
            'ResEnvio' => $this->ResEnvio,
            'ResConsulta' => $this->ResConsulta,
            'IdReferenciaRefcon' => $this->IdReferenciaRefcon,

            'IdAtencion' => $this->Atencion->IdAtencion,
            'IdCuenta' => $this->Atencion->IdCuenta,
        ];
    }
}
