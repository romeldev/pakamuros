<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class CBasicSeguroSisResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
        $fechaCad = str_replace('/', '-', $this->fecCaducidad);
        return [
            'id'             => $this->id,
            'descTipoSeguro' => $this->descTipoSeguro,
            'fecCaducidad'   => dateFormat($fechaCad, 'd-m-Y'),
            // 'fecCaducidad'   => $this->fecCaducidad,
            'estado'         => $this->estado,
            'idNumReg'       => $this->idNumReg,
            'disa'           => $this->disa,
            'tipoFormato'    => $this->tipoFormato,
            'nroContrato'    => $this->nroContrato,
            'sis'            => $this->SisText,
        ];
    }
}
