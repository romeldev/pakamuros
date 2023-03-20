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
            'idReceta'              => $this->idReceta,
            'idItem'                => $this->idItem,
            'CantidadPedida'        => (int)$this->CantidadPedida,
            'PrecioUnitario'        => formatMoney($this->Precio),
            'Precio'                => formatMoney($this->Precio),
            'Total'                 => formatMoney($this->Total),
            'SaldoEnRegistroReceta' => (int)$this->SaldoEnRegistroReceta,
            'SaldoEnDespachoReceta' => (int)$this->SaldoEnDespachoReceta ?? 0,
            'CantidadDespachada'    => (int)$this->CantidadDespachada,
            'idDosisRecetada'       => $this->idDosisRecetada,
            'idEstadoDetalle'       => $this->idEstadoDetalle,
            'MotivoAnulacionMedico' => $this->MotivoAnulacionMedico,
            'observaciones'         => $this->observaciones,
            'IdViaAdministracion'   => $this->IdViaAdministracion,
            'idDiagnostico'         => $this->idDiagnostico,
            'DocumentoDespacho'     => needle($this->detalleItem)->DocumentoDespacho,
            //BIEN
            'IdProducto'            => $this->idItem,
            'Codigo'                => needle($this->itemServ)->Codigo,
            'Cantidad'              => (int)$this->CantidadPedida,
            'Nombre'                => needle($this->itemServ)->Nombre,
        ];
    }
}
