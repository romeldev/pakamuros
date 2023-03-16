<?php

namespace Modules\Caja\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class RecetaResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request
     * @return array
     */
    public function toArray($request)
    {
        $atencion = $this->atencion;
        return [
            'idReceta'              => $this->idReceta,
            'IdPuntoCarga'          => $this->IdPuntoCarga,
            'puntoCargaText'        => $this->puntoCarga->Descripcion,
            "FechaReceta"           => $this->FechaReceta->format('Y-m-d H:i:s'),
            "IdCuentaAtencion"      => $this->idCuentaAtencion,
            "idServicioReceta"      => $this->idServicioReceta,
            "ServicioText"          => $this->servicio->Nombre,
            "idEstado"              => $this->idEstado,
            "estadoText"            => $this->estado->Estado,
            "DocumentoDespacho"     => $this->DocumentoDespacho,
            "idComprobantePago"     => $this->idComprobantePago,
            "idMedicoReceta"        => $this->idMedicoReceta,
            "fechaVigencia"         => $this->fechaVigencia ? $this->fechaVigencia->format('Y-m-d') : null,
            "IdVisitaMedica"        => $this->IdVisitaMedica,
            "IdEvolucion"           => $this->IdEvolucion,
            "IdAtencion"            => $this->IdAtencion,
            "SecuenciaEstancia"     => $this->SecuenciaEstancia,
            "detalles"              => RecetaDetalleResource::collection($this->detalles),
            "Total"                 => formatMoney($this->detalles->sum('Total')),
            //Paciente
            "idTipoFinanciamiento"  => $atencion->IdTipoFinanciamiento,
            "IdPaciente"            => $atencion->IdPaciente,
            "PacienteText"          => $this->atencion->paciente->ApellidosNombres,
            "IdDocIdentidad"        => $this->atencion->paciente->IdDocIdentidad,
            "NroDocumento"          => $this->atencion->paciente->NroDocumento,
            "NroHistoriaClinica"    => $this->atencion->paciente->NroHistoriaClinica,
        ];
    }
}
