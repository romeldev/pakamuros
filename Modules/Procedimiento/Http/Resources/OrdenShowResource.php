<?php

namespace Modules\Procedimiento\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;
use Modules\His\Http\Resources\DocResource;
use Modules\Common\Http\Resources\RecetaFarmResource;
use Modules\Common\Http\Resources\RecetaServResource;

class OrdenShowResource extends JsonResource
{

    public function toArray($request)
    {
        return [
            'IdOrden' => $this->IdOrden,
            'FechaRegistro' => $this->FechaRegistro->format('d/m/Y H:i'),
            'IdAtencion' => $this->IdAtencion,
            'CuentaSolicita' => optional($this->RecetaSolicita)->idCuentaAtencion,
            'IdTipoServicio' => $this->IdTipoServicio,
            'IdServicioSolicita' => $this->IdServicioSolicita,
            'ServicioSolicita' => $this->ServicioSolicita->Nombre,
            'IdMedicoSolicita' => $this->IdMedicoSolicita,
            'MedicoSolicita' => $this->MedicoSolicita->Empleado->ApellidosNombres,
            'IdPaciente' => $this->IdPaciente,
            'NroDocumento' => $this->NroDocumento,
            'IdReceta' => $this->IdReceta,
            'IdEvolucion' => $this->IdEvolucion,
            'IdServicioAtiende' => $this->IdServicioAtiende,
            'ServicioAtiende' => $this->ServicioAtiende->Nombre,
            'IdMedicoAtiende' => $this->IdMedicoAtiende,
            'MedicoAtiende' => $this->MedicoAtiende->Empleado->ApellidosNombres,
            'DescripcionMotivo' => $this->DescripcionMotivo,
            'DescripcionProcedimiento' => $this->DescripcionProcedimiento,
            'DescripcionResultado' => $this->DescripcionResultado,
            'Recomendaciones' => $this->Recomendaciones,
            'DatosOrden' => new DatosOrdenResource($this),
            'DocInformeProcedimiento' => new DocResource($this->DocInformeProcedimiento),
            'Egreso' => new EgresoResource($this),

            'Diagnosticos' => AtencionDiagnosticoResource::collection( $this->EsConsultaExterna ? $this->AtencionProcedimiento->DiagnosticosIngresoProc :  $this->DiagnosticosIngresoProc ),
            'DiagnosticosEgreso' => AtencionDiagnosticoResource::collection( $this->EsConsultaExterna ? $this->AtencionProcedimiento->DiagnosticosEgresoProc : $this->DiagnosticosEgresoProc),
            'RecetasFarm' =>  RecetaFarmResource::collection($this->EsConsultaExterna ? $this->AtencionProcedimiento->RecetasFarm : $this->RecetasFarm),
            'RecetasServ' =>  RecetaServResource::collection($this->EsConsultaExterna ? $this->AtencionProcedimiento->RecetasServ : $this->RecetasServ),
            'Procedimientos' => AtencionProcedimientoResource::collection($this->EsConsultaExterna ? $this->AtencionProcedimiento->Procedimientos : $this->Procedimientos),

            'Triaje' => new TriajeCeResource( $this->EsConsultaExterna ? $this->AtencionProcedimiento->AtencionCe : $this->Evolucion->SignoVital),
            'Atencion' => new AtencionShowResource($this->AtencionProcedimiento),
            'EsConsultaExterna' => $this->EsConsultaExterna,

        ];
    }
}
