<?php

namespace Modules\BancoSangre\Http\Resources\Seleccion;

use Illuminate\Http\Resources\Json\JsonResource;

class ExamenFisicoShowResources extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request
     * @return array
     */
    public function toArray($request)
    {
        return [
            'id'                    => $this->id,
            'SolicitudId'           => $this->solicitud_id,
            'EspecialistaId'        => $this->especialista_id,
            'Peso'                  => $this->peso,
            'Talla'                 => $this->talla,
            'PresionSistolica'      => $this->presion_sistolica,
            'PresionDiastolica'     => $this->presion_diastolica,
            'FrecCardiaca'          => $this->frec_cardiaca,
            'Temperatura'           => $this->temperatura,
            'AccesVenosoId'         => $this->acces_venoso_id,
            'EstadoExamenFisicoId'  => $this->solicitud->estadoexamenfisico_id ?? 1,
            'Observacion'           => $this->observacion,
        ];
    }
}
