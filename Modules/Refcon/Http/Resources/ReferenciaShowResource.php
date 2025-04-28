<?php

namespace Modules\Refcon\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class ReferenciaShowResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
        return [
            /*'IdReferencia' => $this->IdReferencia,
            'IdAtencion' => $this->IdAtencion,
            'IdCuenta' => $this->Atencion->IdCuenta,
            'IdEstabOrigen' => $this->IdEstabOrigen,
            'IdEstabDestino' => $this->IdEstabDestino,
            'IdServicioOrigen' => $this->IdServicioOrigen,
            'IdServicioDestino' => $this->IdServicioDestino,
            'FechaHora' => $this->FechaHora->format('Y-m-d H:i'),
            'IdTipoAtencion' => $this->IdTipoAtencion,
            'IdTipoEnvio' => $this->IdTipoEnvio,
            'IdTipoRegistro' => $this->IdTipoRegistro,
            'IdEspecialidad' => $this->IdEspecialidad,
            'IdCondicionPaciente' => $this->IdCondicionPaciente,
            'IdMotivoReferencia' => $this->IdMotivoReferencia,
            'DetalleMotivo' => $this->DetalleMotivo,
            'Notas' => $this->Notas,
            'DescServicioOrigen' => $this->DescServicioOrigen,
            'DescServicioDestino' => $this->DescServicioDestino,

            'DescEstabOrigen' => $this->EstabOrigen->Nombre,
            'DescEstabDestino' => $this->EstabDestino->Nombre,

            'Cita' => $this->Cita,
            'Paciente' =>  new ReferenciaPacienteResource($this->Paciente),

            'Diagnosticos' => $this->ReferenciaDiagnosticos->map(function($item){
                return [
                    'Codigo' => $item->Codigo,
                    'IdTipoDx' => $item->IdTipoDx,
                    'Descripcion' => $item->Diagnostico->Descripcion,
                ];
            }),

            'Tratamientos' => $this->ReferenciaTratamientos->map(function($item){
                return [
                    'Codigo' => $item->Codigo,
                    'Cantidad' => $item->Cantidad,
                    'CodigoDx' => $item->CodigoDx,
                    'Descripcion' => $item->Descripcion,
                    'Frecuencia' => $item->Frecuencia,
                    'IdUnidadTiempo' => $item->IdUnidadTiempo,
                    'Periodo' => $item->Periodo,
                    'Descripcion' => $item->Medicamento->Nombre,
                ];
            }),

            'Procedimientos' => $this->ReferenciaProcedimientos->map(function($item){
                return [
                    'Codigo' => $item->Codigo,
                    'Grupo' => $item->Grupo,
                    'Descripcion' => $item->Servicio->Nombre,
                ];
            }),

            'Transportes' => $this->TiposTransporte->pluck('IdTipoTransporte'),

            'ResponsableReferencia' => new ResponsableReferenciaResource($this->ResponsableReferencia),
            'ResponsableEstab' => new ResponsableReferenciaResource($this->ResponsableEstab),
            'ResponsableAcompania' => new ResponsableReferenciaResource($this->ResponsableAcompania),

            'Estado' => $this->EstadoReferencia,*/

            'IdSolicitud' => $this->IdSolicitud,
            'IdAtencion' => $this->IdAtencion,
            'IdCuenta' => $this->Atencion->IdCuenta,
            'CodigoTipoRegistro' => $this->CodigoTipoRegistro,
            'CodigoTipoAtencion' => $this->CodigoTipoAtencion,
            'CodigoTipoEnvio' => $this->CodigoTipoEnvio,
            'FechaRegistro' => $this->FechaRegistro,
            'CodigoIpressOrigen' => $this->CodigoIpressOrigen,
            'CodigoUpssOrigen' => $this->CodigoUpssOrigen,
            'CodigoCondicion' => $this->CodigoCondicion,
            'CodigoMotivo' => $this->CodigoMotivo,
            'CodigoCalificacion' => $this->CodigoCalificacion,
            'CalificacionDescripcion' => $this->CalificacionDescripcion,
            'Recomendaciones' => $this->Recomendaciones,
            'NotasObs' => $this->NotasObs,

            'IdReferenciaOrigen'  => $this->IdReferenciaOrigen,
            'NroReferenciaOrigen'  => $this->NroReferenciaOrigen,
            'CodigoIpressDestino'  => $this->CodigoIpressDestino,
            'CodigoUpssDestino'  => $this->CodigoUpssDestino,
            'CodigoEspecialidad'  => $this->CodigoEspecialidad,

            'IpressDestinoDescripcion' => $this->IpressDestino->Nombre,
            'UpssDestinoDescripcion' => $this->UpssDestino->Descripcion,
            'UpssOrigenDescripcion' => $this->UpssOrigen->Descripcion,

            "Cita" => new SolicitudCitaResource($this->SolicitudCita),
            "ResponsableReferencia" => new ResponsableSolicitudResource($this->ResponsableReferencia),
            'ResponsableEstablecimiento' => new ResponsableSolicitudResource($this->ResponsableEstablecimiento),
            'ResponsableAcompania' => new ResponsableSolicitudResource($this->ResponsableAcompania),
            "Paciente" => new SolicitudPacienteResource($this->SolicitudPaciente),
            "Diagnosticos" => SolicitudDiagnosticoResource::collection($this->SolicitudDiagnosticos),
            "Tratamientos" => SolicitudTratamientoResource::collection($this->SolicitudTratamientos),
            "Transportes" => $this->SolicitudTransportes->pluck('CodigoTransporte'),
        ];
    }
}
