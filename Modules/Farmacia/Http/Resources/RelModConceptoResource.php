<?php

namespace Modules\Farmacia\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class RelModConceptoResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request
     * @return array
     */
    public function toArray($request)
    {
        $concepto = $this->concepto;
        return [
            'value'                             => $concepto->idTipoConcepto,
            'text'                              => $concepto->Concepto,
            'codigoMINSA'                       => $concepto->codigoMINSA,
            'TipoSuministro'                    => $this->TipoSuministro,
            'TipoAlmacen'                       => $this->TipoAlmacen,
            'TipoMov'                           => $this->TipoMov,
            'ConceptoCodigo'                    => $this->ConceptoCodigo,
            'DocumentoCodigo'                   => $this->DocumentoCodigo,
            'DocumentoEsAutomatico'             => $this->DocumentoEsAutomatico,
            'DocumentoUltimoNumero'             => $this->DocumentoUltimoNumero,
            'NiDocumentoOrigenCodigo'           => $this->NiDocumentoOrigenCodigo,
            'NiDocumentoOrigenEsAutomatico'     => $this->NiDocumentoOrigenEsAutomatico,
            'NiDocumentoOrigenUltimoNumero'     => $this->NiDocumentoOrigenUltimoNumero,
            'NiDocumentoOrigenId'               => $this->NiDocumentoOrigenId,
            'DocumentoId'                       => $this->DocumentoId,
            'NsFiltroAlmacenDestino'            => $this->NsFiltroAlmacenDestino,
            'NiFiltroAlmacenOrigen'             => $this->NiFiltroAlmacenOrigen,
            'NiEsCompra'                        => $this->NiEsCompra,
            'NiEsDevolucionPaciente'            => $this->NiEsDevolucionPaciente,
            'TipoPrecioParaNiNs'                => $this->TipoPrecioParaNiNs,
            'MuestraLoteParaDespachoNS'         => $this->MuestraLoteParaDespachoNS,
            'NiFiltroAlmacenOrigenCS'           => $this->NiFiltroAlmacenOrigenCS,
            'NsFiltroAlmacenDestinoCS'          => $this->NsFiltroAlmacenDestinoCS,
        ];
    }
}
