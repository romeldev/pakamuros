<?php

namespace Modules\Common\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class CamaResource extends JsonResource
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
            'IdCama' => $this->IdCama,
            'Codigo' => trim($this->Codigo),
            'IdServicioPropietario' => $this->IdServicioPropietario,
            'IdServicioActual' => $this->IdServicioUbicacionActual,
            'IdTipo' => $this->IdTipo,
            'IdEstado' => $this->IdEstadoCama,
            'IdPaciente' => $this->IdPaciente,

            //nuevos campos 
            'ConOxigeno' => $this->ConOxigeno,
            'ConVentilador' => $this->ConVentilador,
            'EquipoMulti' => $this->EquipoMulti,
            'MonitorFetal' => $this->MonitorFetal,
            'BombaInfusion' => $this->BombaInfusion,
            'EsAislado' => $this->EsAislado,
            'IdCamasConOxigeno' => $this->IdCamasConOxigeno,
            'IdCamasConVentilador' => $this->IdCamasConVentilador,

            'Estado' => $this->EstadoCama->Descripcion,
            'Color' => $this->EsAislado 
            ? '#d92121' // Color ámbar para cama aislada
            : optional($this->EstadoCama)->Color, // Color según estado normal
            'Tipo' => $this->TipoCama->Descripcion,

            'IdPaciente' => $this->IdPaciente,
            'IdEstancia' => $this->IdEstancia,
            'Paciente' => new CamaPacienteResource($this->Paciente),

            'ServicioPropietario' => $this->ServicioPropietario->Nombre,

            'IdEstancia' => $this->IdEstancia,
            'IdAtencion' => $this->IdAtencion,
            'IdCuenta' => $this->Atencion->IdCuenta,
            'UltimaEstancia' => new CamaUltimaEstanciaResource($this->Atencion->UltimaEstancia),
        ];
    }
}
