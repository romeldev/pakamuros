<?php

namespace Modules\Procedimiento\Http\Resources;

use App\SIGH\Models\Maestra\OrigenAtencion;
use Illuminate\Http\Resources\Json\JsonResource;
use Modules\CentroQuirurgico\Http\Resources\FirmaResource;
use Modules\ConsultaExterna\Http\Resources\AtencionFuaResource;

class OrdenProcedimientoResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
        //$generaCitaRefcon = $this->AtencionProcedimiento->ServicioIngreso->GeneraCitaRefcon;
        return [
            'IdOrden' => $this->IdOrden,
            'IdAtencion' => $this->IdAtencion,
            'IdCuentaAtencion' => $this->AtencionProcedimiento->IdCuentaAtencion,
            'IdTipoServicio' => $this->IdTipoServicio,
            'TipoServicio' => $this->TipoServicio->Descripcion,
            'IdPaciente' => $this->IdPaciente,
            'Paciente' => $this->NombreCompleto,
            'NroHistoriaClinica' => $this->Paciente->NroHistoriaClinica,
            'NroDocumento' => $this->NroDocumento,
            'Fecha' => $this->FechaRegistro->format('d/m/Y H:i'),
            'TieneAlta' => $this->TieneEgreso,

            'FuenteFinanciamiento' => $this->FuenteFinanciamiento->Descripcion,

            'IdEstadoAtencion' => $this->AtencionProcedimiento->idEstadoAtencion,
            'EstadoAtencion' => $this->AtencionProcedimiento->Estado->Descripcion,
            'EstadoColor' => $this->AtencionProcedimiento->Estado->Color,
            'EstadoOrden' => $this->Estado,

            'IdServicioAtiende' => $this->IdServicioAtiende,
            'ServicioAtiende' => $this->ServicioAtiende->Nombre,

            'FechaTriaje' => $this->AtencionProcedimiento->AtencionCe->TriajeFecha,
            'IdMedicoAtiende' => $this->IdMedicoAtiende,
            'MedicoAtiende' => $this->MedicoAtiende->Empleado->ApellidosNombres,
            'EsConsultaExterna' => $this->EsConsultaExterna,
            'EstadoHis' =>  $this->EsConsultaExterna ? $this->AtencionProcedimiento->HisAtencion->Estado : null,
            'Fua' => $this->EsConsultaExterna ? new AtencionFuaResource($this->Fua) : null,
            //'Firma' => FirmaResource::make($this->Atencion->Firma),
            //'EsOrigenReferencia' => ($this->EsConsultaExterna && $generaCitaRefcon) ?  $this->AtencionProcedimiento->IdOrigenAtencion == OrigenAtencion::CONSULTA_EXTERNA_REFERENCIA : false,
            //'EsRecibidoRefcon' => ($this->EsConsultaExterna && $generaCitaRefcon)? isset($this->AtencionProcedimiento->DatosAdicionales->RecibirPacienteRefcon->IdRecibirReferenciaPaciente) : false,
            //'GeneraCitaRefcon' => $generaCitaRefcon,
            //'EstadoHis' =>  $this->AtencionProcedimiento->HisAtencion->Estado,
           
        ];
    }
}
