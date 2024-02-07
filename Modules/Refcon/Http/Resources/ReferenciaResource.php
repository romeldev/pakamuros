<?php

namespace Modules\Refcon\Http\Resources;

use App\Services\ConsultaReniec;
use App\SIGH\Models\Common\Paciente;
use App\SIGH\Models\Maestra\DocIdentidad;
use Illuminate\Http\Resources\Json\JsonResource;

class ReferenciaResource extends JsonResource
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
            'IdReferencia' => $this->IdReferencia,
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

            'EstabOrigen' => $this->EstabOrigen->Nombre,
            'EstabDestino' => $this->EstabDestino->Nombre,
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
