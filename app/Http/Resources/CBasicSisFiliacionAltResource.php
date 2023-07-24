<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class CBasicSisFiliacionAltResource extends JsonResource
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
            'descTipoSeguro' => null,
            'fecCaducidad'   => dateFormat($this->fecCaducidad, 'd-m-Y'),
            'estado'         => $this->Estado,
            'idNumReg'       => $this->idSiasis,
            'idSiasis'       => $this->idSiasis,
            'disa'           => $this->AfiliacionDisa,
            'tipoFormato'    => $this->AfiliacionTipoFormato,
            'nroContrato'    => $this->AfiliacionNroFormato,
            'sis'            => $this->SisText,
        ];
    }
}
