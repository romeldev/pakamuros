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
            'IdCuentaAtencion' => $this->Atencion->IdCuentaAtencion,
            'IdTipoServicio' => $this->IdTipoServicio,
            'IdPaciente' => $this->IdPaciente,
            'Paciente' => $this->NombreCompleto,
            'NroHistoriaClinica' => $this->Paciente->NroHistoriaClinica,
            'NroDocumento' => $this->NroDocumento,
            //'FechaNacimiento' => $this->Paciente->FechaNacimiento,
            'Fecha' => $this->FechaRegistro->format('d/m/Y H:i'),
            //'FechaEgreso' => $this->FechaEgreso,
            'TieneAlta' => $this->Atencion->TieneAlta,

            //'TipoNumeracion' => $this->Paciente->TipoNumeracion->Descripcion,
            'Plan' => $this->Atencion->FuenteFinanciamiento->Descripcion,

            'IdEstado' => $this->idEstadoAtencion,
            'Estado' => $this->Atencion->Estado->Descripcion,
            'EstadoColor' => $this->Atencion->Estado->Color,


            // CALCULADOS
            //'FechaHoraIngreso' => $this->FechaHoraIngreso,

            // RELACIONES
            //'IdServicioSolicita' => $this->IdServicioSolicita,
            //'ServicioSolicita' => $this->ServicioSolicita->Nombre,
            'IdServicioAtiende' => $this->IdServicioAtiende,
            'ServicioAtiende' => $this->ServicioAtiende->Nombre,
            //'GeneraOrdenTerapia' => $this->ServicioIngreso->GeneraOrdenTerapia ?? null,
   
            
            //'IdEstadoCuenta' => $this->Cuenta->IdEstado,
            //'EstadoCuenta' => $this->Cuenta->Estado->Descripcion,
            //'EstadoCuentaColor' => $this->Cuenta->Estado->Color,

            //'IdUsuarioCrea' => $this->Cuenta->IdUsuarioCrea,
            //'IdUsuarioModifica' => $this->Cuenta->IdUsuarioModifica,
            // 'UsuarioCrea' => $this->Cuenta->UsuarioCrea->ApellidosNombres,
            // 'UsuarioModifica' => $this->Cuenta->UsuarioModifica->Usuario,


            'FechaTriaje' => $this->Atencion->AtencionCe->TriajeFecha,
            'IdMedicoAtiende' => $this->IdMedicoAtiende,
            'MedicoAtiende' => $this->MedicoAtiende->Empleado->ApellidosNombres,
            //'Firma' => FirmaResource::make($this->Atencion->Firma),
            //'EsOrigenReferencia' => false, //$this->Atencion->IdOrigenAtencion == OrigenAtencion::CONSULTA_EXTERNA_REFERENCIA,
            //'EsRecibidoRefcon' => true, //isset($this->Atencion->DatosAdicionales->RecibirPacienteRefcon->IdRecibirReferenciaPaciente),
            //'GeneraCitaRefcon' => false, //$this->ServicioIngreso->GeneraCitaRefcon,
            'EstadoHis' =>  $this->Atencion->HisAtencion->Estado,
           
        ];
    }
}
