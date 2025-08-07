<?php

namespace Modules\Farmacia\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class HojaDevolucionListResource extends JsonResource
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
            'IdDevolucion' => $this->IdDevolucion,
            'IdEstadoDevolucion' => $this->IdEstadoDevolucion,
            'Estado' => $this->estado->Descripcion,
            'EstadoColor' => $this->estado->Color,
            'IdAlmacenOrigen' => $this->IdAlmacenOrigen,
            'AlmacenOrigen' => $this->origen->descripcion,
            'IdAlmacenDestino' => $this->IdAlmacenDestino,
            'AlmacenDestino' => $this->destino->descripcion,
            'FechaDevolucion' => $this->FechaDevolucion->format('Y-m-d H:i:s'),
            'IdCuenta' => $this->IdCuenta,
            'NroCama' => $this->NroCama,
            'Paciente' => $this->paciente->ApellidosNombres,
            'NroDocumento' => $this->paciente->NroDocumento,
            'NroHistoriaClinica' => $this->paciente->NroHistoriaClinica,
            'FechaCreacion' => $this->created_at->format('Y-m-d H:i:s'),
        ];
    }
}
