<?php

namespace Modules\Center\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class FuaJsonAtencionResource extends JsonResource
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
            'IdFua' => $this->IdFua,
            'IdAtencion' => $this->IdAtencion,
            'FechaAtencion' => $this->FechaAtencion,
            'Periodo' => $this->Periodo,
            'Mes' => $this->Mes,
            'FuaDisa' => $this->FuaDisa,
            'Lote' => $this->Lote,
            'Correlativo' => $this->Correlativo,
            'Asegurado' => $this->ApellidosNombres,
            'CodigoPrestacion' => $this->CodigoPrestacion,

            'Formato' => implode('-', [$this->Lote, $this->Correlativo]),
            'Filiacion' => implode('-', [$this->AfiliacionTipoFormato, $this->AfiliacionNroFormato]),

            'FuaJson' => $this->FuaJson,
        ];
    }
}
