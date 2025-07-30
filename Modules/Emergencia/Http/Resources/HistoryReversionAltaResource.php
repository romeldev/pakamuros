<?php

namespace Modules\Emergencia\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class HistoryReversionAltaResource extends JsonResource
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
            'IdAtencionesMotivoEliminarAlta' => $this->IdAtencionesMotivoEliminarAlta,
            'IdAtencion' => $this->IdAtencion,
            'Motivo' => $this->motivo,
            'Usuario' => $this->Usuario->ApellidosNombres,
            'Fecha' => $this->fecha->format('d/m/Y H:i'),
        ];
    }
}
