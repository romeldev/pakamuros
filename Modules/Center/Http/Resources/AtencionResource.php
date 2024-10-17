<?php

namespace Modules\Center\Http\Resources;

use App\SIGH\Models\Maestra\TipoServicio;
use Illuminate\Http\Resources\Json\JsonResource;

class AtencionResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
        $servicio = $this->calServicio();

        return [
            'IdAtencion' => $this->IdAtencion,
            'IdCuenta' => $this->IdCuenta,
            'Fecha' => $this->FechaHoraEgreso,
            'TipoServicio' => $this->TipoServicio->Descripcion,
            'Servicio' => $this->ServicioEgreso->Nombre,
            'NumeroHistoria' => $this->Paciente->NumeroHistoria,
            'ApellidosNombres' => $this->Paciente->ApellidosNombres,
            'TieneAlta' => $this->TieneAlta,

            'TramaJson' => $this->TramaJson->only([
                'IdCentral',
                'Estado',
                'ResCodigo',
                'FechaEnvio',
                'FechaRegistro',
                'FechaActualiza',
            ]),
        ];
    }

    public function calServicio()
    {
        if($this->IdTipoServicio === TipoServicio::CONSULTA_EXTERNA) {
            return $this->ServicioIngreso;
        }else {
            return $this->UltimaEstancia->Servicio;
        }
    }
}
