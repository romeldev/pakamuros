<?php

namespace Modules\Facturacion\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class ValorizacionDetalleResource extends JsonResource
{
    public function toArray($request)
    {   
        return [
            'IdValorizacion' => $this->IdValorizacion,
            'Fecha' => $this->Fecha,
            'TipoProducto' => $this->TipoProducto,
            'IdFinanciamiento' => $this->IdFinanciamiento,
            'IdProducto' => $this->IdProducto,
            'Precio' => $this->Precio,
            'CantidadSolicitada' => $this->CantidadSolicitada,
            'CantidadDespachada' => $this->CantidadDespachada,
            'TotalSolicitado' => $this->TotalSolicitado,
            'TotalDespachado' => $this->TotalDespachado,
            'IdDiagnostico' => $this->IdDiagnostico,
            'EsManual' => $this->EsManual,
            'Excluir' => $this->Excluir,
            'Observacion' => $this->Observacion,
            'Descripcion' => $this->Descripcion,
        ];
    }
}
