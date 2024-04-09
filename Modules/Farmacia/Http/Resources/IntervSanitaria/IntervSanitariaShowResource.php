<?php

namespace Modules\Farmacia\Http\Resources\IntervSanitaria;

use Illuminate\Http\Resources\Json\JsonResource;

class IntervSanitariaShowResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request
     * @return array
     */
    public function toArray($request)
    {
        $detalles = $this->Movimiento->Detalles->sortBy('Item');
        return [
            'MovNumero'             => $this->movNumero,
            'MovTipo'               => $this->movTipo,
            'FechaCreacion'         => $this->Movimiento->fechaCreacion->format('Y-m-d H:i'),
            'EstadoColor'           => $this->Movimiento->idEstadoMovimiento == 1 ? 'success' : 'danger',
            'EstadoId'              => $this->Movimiento->idEstadoMovimiento,
            'Estado'                => $this->Movimiento->Estado->Estado,
            'IdAlmacen'             => $this->Movimiento->idAlmacenOrigen,
            'IdTipoConcepto'        => $this->Movimiento->idTipoConcepto,
            'IdMotivoAnulacion'     => $this->Movimiento->idMotivoAnulacion,
            //
            'IdCoordinador'         => $this->idCoordinador,
            'IdPrescriptor'         => $this->idPrescriptor,
            'IdDiagnostico'         => $this->idDiagnostico,
            'Diagnostico'           => $this->Diagnostico->Descripcion,
            'IdPaciente'            => $this->idPaciente,
            'Paciente'              => $this->Paciente->ApellidosNombres,
            'NroHistoriaClinica'    => $this->Paciente->NroHistoriaClinica,
            'IdComponente'          => $this->idComponente,
            'IdSubComponente'       => $this->idSubComponente,
            'FechaHoraPrescribe'    => $this->FechaHoraPrescribe->format('Y-m-d H:i'),
            //
            'DocumentoNumero'       => $this->Movimiento->DocumentoNumero,
            'DocumentoIdTipo'       => $this->Movimiento->DocumentoIdtipo,
            'Observaciones'         => $this->Movimiento->Observaciones,
            //
            'Detalles'              => DetalleShowResource::collection($detalles),
            'Total'                 => $this->Movimiento->Total,
        ];
    }
}
