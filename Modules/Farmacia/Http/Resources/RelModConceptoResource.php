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
            'IdTipoConcepto'                    => $concepto->idTipoConcepto,
            'text'                              => trim($concepto->Concepto),
            'codigoMINSA'                       => $concepto->codigoMINSA,
            'Concepto'                          => trim($concepto->Concepto),
            'ConceptoCodigo'                    => $this->ConceptoCodigo,
            'TipoSuministro'                    => $this->TipoSuministro,
            'TipoAlmacen'                       => $this->TipoAlmacen,
            'TipoMov'                           => $this->TipoMov,
            'DocumentoId'                       => $this->DocumentoId,
            'Documento'                         => $this->Documento->Nombre,
            'DocumentoAbreviatura'              => $this->Documento->Abreviatura,
            'DocumentoUniqueInYear'             => $this->Documento->UniqueInYear,
            'DocumentoCodigo'                   => $this->DocumentoCodigo,
            'DocumentoEsAutomatico'             => $this->DocumentoEsAutomatico,
            'DocumentoUltimoNumero'             => $this->DocumentoUltimoNumero,
            'NiDocumentoOrigenId'               => $this->NiDocumentoOrigenId,
            'NiDocumentoOrigen'                 => $this->DocumentoOrigen->Nombre,
            'NiDocumentoOrigenAbreviatura'      => $this->DocumentoOrigen->Abreviatura,
            'NiDocumentoOrigenUniqueInYear'     => $this->DocumentoOrigen->UniqueInYear,
            'NiDocumentoOrigenCodigo'           => $this->NiDocumentoOrigenCodigo,
            'NiDocumentoOrigenEsAutomatico'     => $this->NiDocumentoOrigenEsAutomatico,
            'NiDocumentoOrigenUltimoNumero'     => $this->NiDocumentoOrigenUltimoNumero,
            'NsFiltroAlmacenDestino'            => $this->NsFiltroAlmacenDestino,
            'NiFiltroAlmacenOrigen'             => $this->NiFiltroAlmacenOrigen,
            'NiEsDevolucionPaciente'            => $this->NiEsDevolucionPaciente,
            'NiEsCompra'                        => $this->NiEsCompra,
            'NiFiltroAlmacenOrigenCS'           => $this->NiFiltroAlmacenOrigenCS,
            'NsFiltroAlmacenDestinoCS'          => $this->NsFiltroAlmacenDestinoCS,
            'TipoPrecioParaNiNs'                => $this->TipoPrecioParaNiNs,
            'MuestraLoteParaDespachoNS'         => $this->MuestraLoteParaDespachoNS,
        ];
    }
}
