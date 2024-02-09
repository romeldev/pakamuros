<?php

namespace Modules\Farmacia\Http\Resources\NotaIngreso;

use Illuminate\Http\Resources\Json\JsonResource;
use Modules\Caja\Models\CajaComprobantePago;

class NotaIngresoShowResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request
     * @return array
     */
    public function toArray($request)
    {
        $notaIngreso = $this->notaIngreso;
        $comprobante = $this->documentoView->comprobante;
        $atencion = $notaIngreso->atencion;
        $ServicioActual = $atencion->EstanciaActual->Servicio ?? $atencion->ServicioIngreso;
        return [
            'MovNumero'             => $this->MovNumero,
            'MovTipo'               => $this->MovTipo,
            'FechaCreacion'         => $this->fechaCreacion->format('d-m-Y H:i'),
            'EstadoColor'           => $this->idEstadoMovimiento == 1 ? 'success' : 'danger',
            'EstadoId'              => $this->idEstadoMovimiento,
            'Estado'                => $this->estado->Estado,
            'IdAlmacenOrigen'       => $this->idAlmacenOrigen,
            'AlmacenOrigen'         => $this->origen->descripcion,
            'IdAlmacenDestino'      => $this->idAlmacenDestino,
            'AlmacenDestino'        => $this->destino->descripcion,
            'IdTipoConcepto'        => $this->idTipoConcepto,
            //
            'DocumentoId'           => $this->DocumentoIdtipo,
            'DocumentoOrigenId'     => $notaIngreso->OrigenIdTipo,
            'TipoCompraId'          => $notaIngreso->idTipoCompra,
            'Observaciones'         => $this->Observaciones,
            //
            'DocumentoNumero'       => $this->DocumentoNumero,
            'DocumentoOrigenNumero' => $notaIngreso->OrigenNumero,
            'TipoProcesoId'         => $notaIngreso->idTipoProceso,
            'FechaRecepcion'        => $notaIngreso->DocumentoFechaRecepcion ? $notaIngreso->DocumentoFechaRecepcion->format('Y-m-d') : null,
            'FechaDocOrigen'        => $notaIngreso->OrigenFecha ? $notaIngreso->OrigenFecha->format('Y-m-d') : null,
            'NroProceso'            => $notaIngreso->NumeroProceso,
            //
            'RUC'                   => null,
            'Proveedor'             => null,
            'IdComprobantePago'     => $comprobante->IdComprobantePago ?? null,
            'Foraneo'               => $comprobante->IdComprobantePago ? true : false,
            'Serie'                 => $comprobante->NroSerie ?? null,
            'Correlativo'           => $comprobante->NroDocumento ?? null,
            'RazonSocial'           => $comprobante->RazonSocial ?? null,
            'Cuenta'                => $notaIngreso->idCuentaAtencion,
            'CuentaInfo'            => null,
            'HC'                    => $notaIngreso->paciente ? $notaIngreso->paciente->NroHistoriaClinica : null,
            'Paciente'              =>$notaIngreso->paciente ? $notaIngreso->paciente->FullName : null,
            'Detalles'              => DetalleShowResource::collection($this->detalles),
            // 'TipoPrecioNiN'         => null,
            // 'EsUnaDonacionOestrategico' => null,
            'Total'                 => $this->Total,
            'CuentaInfo' => !isset($atencion->IdAtencion) ? '' : (implode(' ', [
                "F.ING:" . $atencion->FechaHoraIngreso->format('Y-m-d H:i'),
                "(" . $atencion->tipoFinanciamiento->Descripcion . ")",
                "(" . $atencion->Cuenta->Estado->Descripcion . ")",
                "(" . $ServicioActual->TipoServicio->Abreviatura . ")",
                "(" . $ServicioActual->Nombre . ")",
            ]))
        ];
    }
}
