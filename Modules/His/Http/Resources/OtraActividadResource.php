<?php

namespace Modules\His\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class OtraActividadResource extends JsonResource
{

    public function toArray($request)
    {
        return [
            'Id'            => $this->Id,
            'IdAtencion'    => $this->IdAtencion,
            'IdProducto'    => $this->IdProducto,
            'Codigo'        => $this->Producto->Codigo,
            'IdSubclasificacionDx' => $this->IdSubclasificacionDx,
            'Actividad'      => $this->Producto->Nombre,

            'IdHisLab'      => $this->IdHisLab,
            'IdHisLab2'     => $this->IdHisLab2,
            'IdHisLab3'     => $this->IdHisLab3,

            'HisLab' => $this->HisLab,
            'HisLab2' => $this->HisLab2,
            'HisLab3' => $this->HisLab3,
            'SubClasificacionDx' => $this->SubClasificacionDx->Descripcion,

            'LabNumeric' => $this->getValorNumeric(1),
            'Lab2Numeric' => $this->getValorNumeric(2),
            'Lab3Numeric' => $this->getValorNumeric(3),

        ];
    }

    private function getValorNumeric($num){
        $array = explode(';', $this->ValorNumericoLabs);
        return $array[$num-1] ?? null;
    }
}
