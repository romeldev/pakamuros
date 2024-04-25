<?php

namespace Modules\Caja\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class ComprobanteDocResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request
     * @return array
     */
    public function toArray($request)
    {
        $paciente = needle($this->paciente);
        $farmacia = needle($this->farmacia);
        $haveDataAdic = isset($this->datoAdicional);
        $datoAdicional = needle($this->datoAdicional);
        return [
            'IdComprobantePago'     => $this->IdComprobantePago,
            'NroSerie'              => $this->NroSerie,
            'NroDocumento'          => $this->NroDocumento,
            'RazonSocial'           => $this->RazonSocial,
            'idTurno'               => $this->idTurno,
            'cajaTurno_text'        => $this->turno->Descripcion,
            'idCaja'                => $this->idCaja,
            'caja_text'             => $this->caja->Descripcion,
            'IdCajero'              => $this->IdCajero,
            'cajero_text'           => $this->cajero->FullName,
            'cajero_abrev'         => $this->cajero->AbreviaturaFormal,
            'cajero_nombre'         => $this->cajero->apellidosNombres,
            'idFormaPago'           => $this->idFormaPago,
            'formaPago_text'        => $this->formaPago->Descripcion,
            'paciente_text'         => $paciente->FullName,
            'NroHistoriaClinica'    => $paciente->NroHistoriaClinica,
            'FechaCobranza'         => $this->FechaCobranza->format('d-m-Y H:i'),
            'IdCuentaAtencion'      => $this->IdCuentaAtencion,
            'IdEstadoComprobante'   => $this->IdEstadoComprobante,
            'estadoComprobante_text'=> $this->estadoComprobante->Descripcion,
            'IdTipoOrden'           => $this->IdTipoOrden,
            'tipoOrden_text'        => $this->tipoOrden->Descripcion,
            'IdTipoComprobante'     => $this->IdTipoComprobante,
            'tipoComprobante_text'  => $this->tipoComprobante->Descripcion,
            'idFarmacia'            => $this->idFarmacia,
            'farmacia_text'         => $farmacia->descripcion,
            'SubTotal'              => formatMoney($this->SubTotal),
            'IGV'                   => formatMoney($this->IGV),
            'Adelantos'             => formatMoney($this->Adelantos),
            'Exoneraciones'         => formatMoney($this->Exoneraciones),
            'Total'                 => formatMoney($this->Total),
            'UrlEmisionFactControl' => $this->UrlEmisionFactControl,
            'NotaCreditoUrl'        => $this->UrlAnulacionFactControl,
            'IdDevolucion'          => $this->devolucion->idDevolucion,
            'NotaCreditoNumero'     => $this->NumeroNotaCredito,
            'NotaCreditoFilename'   => $this->FileNameNotaCredito,
            'IdPreventa'            => $this->IdPreventa,
            'IdOrdenPago'           => $this->IdOrdenPago,
            //DATOS ADICIONALES
            'fact_doc_id_receptor'  => $haveDataAdic ? $datoAdicional->fact_doc_id_receptor : $this->fact_doc_id,
            'tipo_doc_receptor'     => $haveDataAdic ? $datoAdicional->factIdenDoc->name : $this->TipDoc,
            'nro_doc_receptor'      => $haveDataAdic ? $datoAdicional->nro_doc_receptor : $this->NumDocRaw,
            'razon_social_receptor' => $haveDataAdic ? $datoAdicional->razon_social_receptor : $this->RazonSocial,
            //'Total' => sunatMoney($this->Total),


            'FechaEmision'         => $this->FechaCobranza,

        ];
        return parent::toArray($request);
    }
}
