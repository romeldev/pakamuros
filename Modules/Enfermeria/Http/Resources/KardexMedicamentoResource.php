<?php

namespace Modules\Enfermeria\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class KardexMedicamentoResource extends JsonResource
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
            'IdMedicamento'             => $this->IdMedicamento,
            'IdKardex'                  => $this->IdKardex,
            'IdTipoFinanciamiento'      => $this->IdTipoFinanciamiento,
            'TipoFinanciamiento'        => $this->TipoFinanciamiento->Descripcion,
            'IdInsumo'                  => $this->IdInsumo,
            'Insumo'                    => $this->Insumo->Nombre,
            'Abreviatura'               => $this->Abreviatura,
            'IdViaAdministracion'       => $this->IdViaAdministracion,
            'Via'                       => $this->Via->Descripcion,
            'IdFrecuencia'              => $this->IdFrecuencia,
            'Frecuencia'                => $this->Frecuencia->Descripcion,
            'DosisUnitaria'             => $this->DosisUnitaria,
            'UnidadMedida'              => $this->UnidadMedida,
            'DuracionTratamiento'       => $this->DuracionTratamiento,
            'FrecuenciaPersonalizada'   => $this->FrecuenciaPersonalizada,
            'FechaRegistro'             => $this->FechaRegistro,
            'IdEmpleado'                => $this->IdEmpleado,
            'Observaciones'             => $this->Observaciones,
        ];
    }
}
