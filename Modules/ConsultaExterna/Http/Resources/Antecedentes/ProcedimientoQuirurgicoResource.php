<?php

namespace Modules\ConsultaExterna\Http\Resources\Antecedentes;

use Illuminate\Http\Resources\Json\JsonResource;

class ProcedimientoQuirurgicoResource extends JsonResource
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
            'IdQuirurgicoProcedimiento' => $this->IdQuirurgicoProcedimiento,
            'IdDetalleQuirurgico'   => $this->IdDetalleQuirurgico,
            'IdProducto'         => $this->IdProducto,  
            'IdDiagnostico' =>  $this->IdDiagnostico,
            'Tipo' =>  $this->Tipo,
            'EstablecimientoProcedimiento' =>  $this->EstablecimientoProcedimiento,
            'Nombre' =>  $this->Procedimiento->Nombre,
            'FechaAntecedente' => $this->FechaAntecedente,
        ];
    }
}
