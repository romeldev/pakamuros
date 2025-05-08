<?php

namespace Modules\Refcon\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class RecibirCitaShowResource extends JsonResource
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
            'IdAtencion' => $this->IdAtencion,
            'IdCuenta' => $this->Atencion->IdCuenta,
            'CodigoTipoRegistro' => $this->CodigoTipoRegistro,
            'CodigoTipoAtencion' => $this->CodigoTipoAtencion,
            'CodigoTipoEnvio' => $this->CodigoTipoEnvio,
            'FechaRegistro' => $this->FechaRegistro,
            'CodigoIpressOrigen' => $this->CodigoIpressOrigen,
            'CodigoUpssOrigen' => $this->CodigoUpssOrigen,
            'CodigoCondicion' => $this->CodigoCondicion,
            'CodigoMotivo' => $this->CodigoMotivo,
            'MotivoDescripcion' => $this->MotivoDesripcion,
            'CodigoCalificacion' => $this->CodigoCalificacion,
        ];
    }
}
