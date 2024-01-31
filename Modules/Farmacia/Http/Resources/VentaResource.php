<?php

namespace Modules\Farmacia\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class VentaResource extends JsonResource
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
            'IdReceta'              => $this->idReceta,
            'TipoVenta'             => $this->tipoVenta,
            'Despachado'            => true,
            'MovNumero'             => $this->movNumero,
            'MovTipo'               => $this->movTipo,
            'IdPrescriptor'         => $this->idPrescriptor,
            'IdTipoFinanciamiento'  => $this->idTipoFinanciamiento,
            'TipoFinanciamiento'    => $this->tipoFinanciamiento->Descripcion,
            'IdFuenteFinanciamiento'=> $this->idFuenteFinanciamiento,
            'FuenteFinanciamiento'  => $this->fuenteFinanciamiento->Descripcion ?? null,
            'Recalculo'             => $this->recalculo(),
            'IdCuenta'              => $this->idCuentaAtencion,
            'AtencionText'          => $this->atencionText(),
            'FuaCodigoPrestacion'   => $this->atencion->datosAdicionales->FuaCodigoPrestacion ?? null,
            'EstadoCuentaColor'     => $this->atencion->cuenta->estado->Color ?? null,
            'IdPreVenta'            => $this->idPreVenta,
            'IdTipoReceta'          => $this->idTipoReceta,
            'IdPaciente'            => $this->idPaciente,
            'Paciente'              => $this->paciente->FullName ?? null,
            'NroHistoriaClinica'    => $this->paciente->NroHistoriaClinica ?? null,
            'Movimiento'            => $this->movimiento,
            'FechaCreacion'         => $this->movimiento->fechaCreacion->format('Y-m-d H:i'),
            'FechaHoraPrescribe'    => $this->FechaHoraPrescribe->format('Y-m-d H:i'),
            'DocumentoNumero'       => $this->movimiento->DocumentoNumero,
            'DocumentoIdtipo'       => $this->movimiento->DocumentoIdtipo,
            'DocumentoTipo'         => $this->movimiento->tipoDocumento,
            'EstadoColor'           => $this->movimiento->idEstadoMovimiento === 0 ? 'error' : 'success',
            'Estado'                => $this->movimiento->estado->Estado,
            'IdEstado'              => $this->movimiento->idEstadoMovimiento,
            'Usuario'               => $this->movimiento->empleado->FullName,
            'Total'                 => $this->movimiento->Total,
            'IdAlmacen'             => $this->movimiento->idAlmacenOrigen,
            'FarmaciaOrigen'        => $this->movimiento->origen->descripcion,
            'Detalles'              => VentaDetalleResource::collection($this->detalles),
            'EsPreventa'            => false,
        ];
    }

    private function atencionText(){
        if (!$this->atencion) return null;
        return implode("",[
            'F.ING:',
            $this->atencion->FechaIngreso->format('d-m-Y'),
            " (",
            $this->atencion->tipoServicio->Abreviatura,
            ") (Estado:",
            $this->atencion->cuenta->estado->Descripcion,
            ") (",
            $this->atencion->servicioIngreso->Nombre,
            ")"
        ]);
    }

    /*
    verifca si el despacho tuvo otro PRODUCTO/PLAN hubo RECALCULO
    */
    private function recalculo(){
        return $this->idFuenteFinanciamiento === optional($this->atencion)->idFuenteFinanciamiento;
    }
}
