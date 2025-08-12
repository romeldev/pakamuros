<?php

namespace Modules\Farmacia\Http\Resources\Venta;

use Illuminate\Http\Resources\Json\JsonResource;

class VentaShowResource extends JsonResource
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
            'IdReceta'              => $this->idPreVenta ? $this->Preventa->IdReceta :  $this->idReceta,
            'TipoVenta'             => $this->tipoVenta,
            'Despachado'            => true,
            'MovNumero'             => $this->movNumero,
            'MovTipo'               => $this->movTipo,
            'IdPrescriptor'         => $this->idPrescriptor,
            'IdTipoFinanciamiento'  => $this->idTipoFinanciamiento,
            'TipoFinanciamiento'    => $this->TipoFinanciamiento->Descripcion,
            'IdFuenteFinanciamiento'=> $this->idFuenteFinanciamiento,
            'FuenteFinanciamiento'  => $this->FuenteFinanciamiento->Descripcion ?? null,
            'Recalculo'             => $this->recalculo(),
            'IdCuenta'              => $this->idCuentaAtencion,
            'AtencionText'          => $this->atencionText(),
            'FuaCodigoPrestacion'   => $this->Atencion->DatosAdicionales->FuaCodigoPrestacion ?? null,
            'EstadoCuentaColor'     => $this->Atencion->Cuenta->Estado->Color ?? null,
            'IdPreVenta'            => $this->idPreVenta,
            'IdTipoReceta'          => $this->idTipoReceta,
            'IdPaciente'            => $this->idPaciente,
            'Paciente'              => $this->Paciente->FullName ?? null,
            'NroHistoriaClinica'    => $this->Paciente->NroHistoriaClinica ?? null,
            'FechaHoraPrescribe'    => $this->FechaHoraPrescribe->format('Y-m-d H:i'),
            'Movimiento'            => $this->Movimiento,
            'FechaCreacion'         => $this->Movimiento->fechaCreacion->format('Y-m-d H:i'),
            'DocumentoNumero'       => $this->Movimiento->DocumentoNumero,
            'DocumentoIdTipo'       => $this->Movimiento->DocumentoIdtipo,
            'DocumentoTipo'         => $this->Movimiento->tipoDocumento,
            'EstadoColor'           => $this->Movimiento->idEstadoMovimiento === 0 ? 'error' : 'success',
            'Estado'                => $this->Movimiento->Estado->Estado,
            'IdEstado'              => $this->Movimiento->idEstadoMovimiento,
            'Usuario'               => $this->Movimiento->Empleado->FullName,
            'Total'                 => $this->Movimiento->Total,
            'IdMotivoAnulacion'     => $this->Movimiento->IdMotivoAnulacion,
            'IdAlmacen'             => $this->Movimiento->idAlmacenOrigen,
            'FarmaciaOrigen'        => $this->Movimiento->Origen->descripcion,
            'Detalles'              => VentaDetalleResource::collection($this->MovDetalles),
            'EsPreventa'            => false,
            'IdDiagnostico'         => $this->idDiagnostico,
            'Diagnostico'           => optional($this->Diagnostico)->Descripcion,
            'IdEvolucion'           => $this->idPreVenta ? ($this->Preventa->RecetaFarm->IdEvolucion ?? null) :  $this->Receta->IdEvolucion ?? null,
            'IdTipoRecetaAtencion'  => $this->Receta->IdTipoRecetaAtencion,
            'Recibe'                => $this->Receta->EsRecetaEspecial ? $this->DatosAdicionales->only(['IdTipoDocumento','NroDocumento','ApellidosNombre','Direccion']) : null,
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
