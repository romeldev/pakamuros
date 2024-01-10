<?php

namespace Modules\Common\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;
use Modules\Facturacion\Models\TipoFinanciamiento;

class TipoFinanciamientoResource extends JsonResource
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
            'IdTipoFinanciamiento'  => $this->IdTipoFinanciamiento,
            'Descripcion'           => $this->Descripcion,
            'esOficina'             => $this->esOficina,
            'esSalida'              => $this->esSalida,
            'SeIngresPrecios'       => $this->SeIngresPrecios,
            'EsFarmacia'            => $this->EsFarmacia,
            'idCajaTiposComprobante'=> $this->idCajaTiposComprobante,
            'tipoVentaNombre'       => $this->devolverTipoVenta($this->tipoVenta),
            'tipoVenta'             => $this->tipoVenta,
            'SeImprimeComprobante'  => $this->SeImprimeComprobante,
            'esFuenteFinanciamiento'=> $this->esFuenteFinanciamiento,
            'GeneraPagoNombre'      => $this->devolverGeneraPago($this->GeneraPago),
            'GeneraPago'            => $this->GeneraPago,
            'idTipoConcepto'        => $this->idTipoConcepto,
            'tipoConcepto'          => $this->tipoConcepto,
            'cajaTipoComprobante'   => $this->cajaTipoComprobante,
        ];
    }

    public function devolverTipoVenta($valor){
        $result = null;
        foreach (TipoFinanciamiento::TIPOVENTA as $opcion) {
            if ($opcion['value'] === $valor) {
                $result = $opcion['text'];
                break;
            }
        }
        return $result;
    } 
    public function devolverGeneraPago($valor){
        $result = null;
        foreach (TipoFinanciamiento::GENERAPAGO as $opcion) {
            if ($opcion['value'] === $valor) {
                $result = $opcion['text'];
                break;
            }
        }
        return $result;
    } 
}
