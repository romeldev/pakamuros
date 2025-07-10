<?php

namespace Modules\Susalud\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class AcreditacionResource extends JsonResource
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
            'ID'  => $this->ID,
            'NRO_AUTORIZACION'  => $this->NRO_AUTORIZACION,
            'ID_TIPO_DOCUMENTO'  => $this->ID_TIPO_DOCUMENTO,
            'NUMERO_DOCUMENTO'  => $this->NUMERO_DOCUMENTO,
            'APELLIDO_PATERNO'  => $this->APELLIDO_PATERNO,
            'APELLIDO_MATERNO'  => $this->APELLIDO_MATERNO,
            'NOMBRES'  => $this->NOMBRES,
            'CO_IAFAS'  => $this->CO_IAFAS,
            'CO_AFILIACION'  => $this->CO_AFILIACION,
            'ID_PACIENTE'  => $this->ID_PACIENTE,
            'ID_TRANSACTION'  => $this->ID_TRANSACTION,
            'FULLNAME'  => $this->getFullname(),
            'NO_IAFAS'  => $this->Iafas->NO_SHORTNAME,
        ];
    }
}
