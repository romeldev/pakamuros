<?php

namespace Modules\Farmacia\Http\Resources\Venta;

use Illuminate\Http\Resources\Json\JsonResource;

class PreventaResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request
     * @return array
     */
    public function toArray($request)
    {
        request()->merge(['idAlmacen' => $this->idAlmacen]);
        return [
            'Despachado'            => false,
            'TipoVenta'             => 'P',
            'PreventaNumero'        => $this->idPreventa.'F',
            'MovNumero'             => $this->movNumero,
            'MovTipo'               => $this->movTipo,
            'IdPrescriptor'         => $this->idPrescriptor,
            //'IdReceta'              => $this->receta->idReceta ?? null,
            'IdReceta'              => $this->IdReceta, // add
            'IdTipoFinanciamiento'  => $this->idTipoFinanciamiento,
            'IdDiagnostico'         => $this->idDiagnostico,
            'TipoFinanciamiento'    => $this->tipoFinanciamiento->Descripcion ?? null,
            // 'IdFuenteFinanciamiento'=> $this->idFuenteFinanciamiento,
            'IdCuenta'              => $this->idCuentaAtencion,
            'IdPreVenta'            => $this->idPreventa,
            'AtencionText'          => $this->atencionText(),
            'FuaCodigoPrestacion'   => $this->atencion->datosAdicionales->FuaCodigoPrestacion ?? null,
            'EstadoCuentaColor'     => $this->atencion->cuenta->estado->Color ?? null,
            'FuenteFinanciamiento'  => $this->atencion->fuenteFinanciamiento->Descripcion ?? null,
            'IdTipoReceta'          => $this->idTipoReceta,
            'IdEstadoPreventa'      => $this->idEstadoPreventa,
            'EstadoColor'           => $this->idEstadoPreventa === 0 ? 'error' : ($this->idEstadoPreventa === 2 ? 'success' : 'warning'),
            'FechaCreacion'         => $this->FechaCreacion->format('Y-m-d') . ' ' . $this->HoraCreacion,
            'FechaHoraPrescribe'    => $this->FechaHoraPrescribe->format('Y-m-d H:i'),
            'Total'                 => $this->Total,
            'IdAlmacen'             => $this->idAlmacen,
            'Paciente'              => $this->paciente->ApellidosNombres ?? null,
            'NroHistoriaClinica'    => $this->paciente->NroHistoriaClinica ?? null,
            'Estado'                => $this->estado->Estado,
            'FarmaciaOrigen'        => $this->almacen->descripcion,
            'Usuario'               => $this->vendedor->FullName,
            'DocumentoNumero'       => optional($this->movimientoVenta)->movimiento->DocumentoNumero ?? null,
            'DocumentoIdtipo'       => optional($this->movimientoVenta)->movimiento->DocumentoIdtipo ?? null,
            'IdMotivoAnulacion'     => optional($this->movimientoVenta)->movimiento->IdMotivoAnulacion ?? null,
            'IdFactDocIdent'        => $this->IdFactDocIdent,
            'DocIdentidadExt'       => $this->DocIdentidadExt,
            'PacienteExt'           => $this->PacienteExt,
            'Detalles'              => PreventaDetalleResource::collection($this->detalles),
            'EsPreventa'            => true,
            'CanEdit'               => $this->canEdit(),
            'CanDelete'             => $this->canDelete(),
            'IdEvolucion'           => $this->RecetaFarm->IdEvolucion ?? null,
            'IdTipoRecetaAtencion'  => $this->recetaFarm->IdTipoRecetaAtencion ?? null,
            'Recibe'                => /*$this->recetaFarm->EsRecetaEspecial ?*/ $this->DatosAdicionales->only(['IdTipoDocumento','NroDocumento','ApellidosNombre','Direccion']) ?? null,
        ];
    }

    private function canEdit(){
        return $this->idEstadoPreventa === 1;
    }

    private function canDelete(){
        return $this->idEstadoPreventa === 1;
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
}
