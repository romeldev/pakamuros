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
        // dentro de toArray() o donde calcules el color
        $default = '#9E9E9E'; // fallback por si no hay color en EstadoCama
        $estadoColor = optional($this->EstadoCama)->Color ?? $default;

        // normalizar valores
        $isAislado = (bool) $this->EsAislado;
        $isVirtual = (bool) $this->EsVirtual;
        $idEstado = isset($this->IdEstado) ? (int) $this->IdEstado : null;

        $color = $estadoColor; // valor por defecto

        if ($isAislado) {
            if ($idEstado !== 2) {
                $color = $this->Color ?? '#d92121'; // usa color del registro o fallback
            } else {
                $color = $estadoColor; // caso EsAislado y estado == 2
            }
        } elseif ($isVirtual) {
            if ($idEstado !== 2) {
                $color = '#238265'; // color fijo para virtual + estado != 2
            } else {
                $color = $estadoColor; // EsVirtual y estado == 2
            }
        } else {
            $color = $estadoColor; // demás casos
        }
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
            'EsVirtual' => $this->EsVirtual,
            'IdCamasConOxigeno' => $this->IdCamasConOxigeno,
            'IdCamasConVentilador' => $this->IdCamasConVentilador,

            'Estado' => $this->EstadoCama->Descripcion,
            'Color' => $color,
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
