<?php

namespace Modules\Enfermeria\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class KardexSolucionResource extends JsonResource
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
            'IdSolucion'                => $this->IdSolucion,
            'IdTipoSolucion'            => $this->IdTipoSolucion,
            'TipoSolucion'              => $this->Tipo->Descripcion,
            'IdKardex'                  => $this->IdKardex,
            'IdTipoFinanciamiento'      => $this->IdTipoFinanciamiento,
            'TipoFinanciamiento'        => $this->TipoFinanciamiento->Descripcion,
            'Solucion'                  => $this->Solucion,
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
            'Insumos'                   => KardexSolucionInsumoResource::collection($this->Insumos),
            // 'Administraciones'          => KardexSolucionAdministracionResource::collection($this->Administraciones),
        ];
    }
}
