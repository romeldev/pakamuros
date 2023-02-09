<?php

namespace Modules\Caja\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class RecetaDetalleResource extends JsonResource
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
            'idReceta' => $this->idReceta,
            'idItem' => $this->idItem,
            'CantidadPedida' => $this->CantidadPedida,
            'Precio' => formatMoney($this->Precio),
            'Total' => formatMoney($this->Total),
            'SaldoEnRegistroReceta' => $this->SaldoEnRegistroReceta,
            'SaldoEnDespachoReceta' => $this->SaldoEnDespachoReceta,
            'CantidadDespachada' => $this->CantidadDespachada,
            'idDosisRecetada' => $this->idDosisRecetada,
            'idEstadoDetalle' => $this->idEstadoDetalle,
            'MotivoAnulacionMedico' => $this->MotivoAnulacionMedico,
            'observaciones' => $this->observaciones,
            'IdViaAdministracion' => $this->IdViaAdministracion,
            'idDiagnostico' => $this->idDiagnostico,
            'DocumentoDespacho' => needle($this->detalleItem)->DocumentoDespacho,
        ];
    }
}
