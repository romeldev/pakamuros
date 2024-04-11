<?php

namespace Modules\Farmacia\Http\Resources\Donacion;

use Illuminate\Http\Resources\Json\JsonResource;

class DonacionShowResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request
     * @return array
     */
    public function toArray($request)
    {
        $detalles = $this->Detalles->sortBy('Item');
        return [
            'MovNumero'             => $this->MovNumero,
            'MovTipo'               => $this->MovTipo,
            'FechaCreacion'         => $this->fechaCreacion->format('Y-m-d H:i'),
            'EstadoColor'           => $this->idEstadoMovimiento == 1 ? 'success' : 'danger',
            'EstadoId'              => $this->idEstadoMovimiento,
            'Estado'                => $this->Estado->Estado,
            'IdAlmacen'             => $this->idAlmacenOrigen,
            'IdTipoConcepto'        => $this->idTipoConcepto,
            'DocumentoIdTipo'       => $this->DocumentoIdtipo,
            'DocumentoNumero'       => $this->DocumentoNumero,
            'Observaciones'         => $this->Observaciones,
            //donacion
            'IdCuentaAtencion'              => $this->Donacion->idCuentaAtencion,
            'CuentaInfo'                    => $this->Donacion->Cuenta->Atencion->InfoText,
            'IdPrescriptorReceta'           => $this->Donacion->idPrescriptorReceta,
            'IdCoordinadorServicioSocial'   => $this->Donacion->idCoordinadorServicioSocial,
            'IdDiagnostico'                 => $this->Donacion->idDiagnostico,
            'Diagnostico'                   => $this->Donacion->idDiagnostico ? '(' . trim($this->Donacion->Diagnostico->CodigoCIE10) . ') ' . $this->Donacion->Diagnostico->Descripcion : null,
            //
            'Paciente'              => $this->donacion->paciente->ApellidosNombres,
            'IdPaciente'            => $this->donacion->paciente->IdPaciente,
            'NroHistoriaClinica'    => $this->donacion->paciente->NroHistoriaClinica,
            'Detalles'              => DetalleShowResource::collection($detalles),
            'Total'                 => $this->Total,
        ];
    }
}
