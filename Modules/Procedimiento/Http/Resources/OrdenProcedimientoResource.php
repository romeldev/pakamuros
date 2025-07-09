<?php

namespace Modules\Procedimiento\Http\Resources;

use App\SIGH\Models\Maestra\OrigenAtencion;
use Illuminate\Http\Resources\Json\JsonResource;
use Modules\CentroQuirurgico\Http\Resources\FirmaResource;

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
            //'FechaNacimiento' => $this->Paciente->FechaNacimiento,
            'Fecha' => $this->FechaRegistro->format('d/m/Y H:i'),
            'TieneAlta' => $this->TieneEgreso,

            'FuenteFinanciamiento' => $this->FuenteFinanciamiento->Descripcion,

            'IdEstado' => $this->idEstadoAtencion,
            'Estado' => $this->AtencionProcedimiento->Estado->Descripcion,
            'EstadoColor' => $this->AtencionProcedimiento->Estado->Color,

            'IdServicioAtiende' => $this->IdServicioAtiende,
            'ServicioAtiende' => $this->ServicioAtiende->Nombre,

            'FechaTriaje' => $this->AtencionProcedimiento->AtencionCe->TriajeFecha,
            'IdMedicoAtiende' => $this->IdMedicoAtiende,
            'MedicoAtiende' => $this->MedicoAtiende->Empleado->ApellidosNombres,
            //'Firma' => FirmaResource::make($this->Atencion->Firma),
            //'EsOrigenReferencia' => false, //$this->Atencion->IdOrigenAtencion == OrigenAtencion::CONSULTA_EXTERNA_REFERENCIA,
            //'EsRecibidoRefcon' => true, //isset($this->Atencion->DatosAdicionales->RecibirPacienteRefcon->IdRecibirReferenciaPaciente),
            //'GeneraCitaRefcon' => false, //$this->ServicioIngreso->GeneraCitaRefcon,
            //'EstadoHis' =>  $this->AtencionProcedimiento->HisAtencion->Estado,
           
        ];
    }
}
