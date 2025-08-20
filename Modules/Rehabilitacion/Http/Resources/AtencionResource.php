<?php

namespace Modules\Rehabilitacion\Http\Resources;

use App\SIGH\Models\Maestra\OrigenAtencion;
use Carbon\Carbon;
use Illuminate\Http\Resources\Json\JsonResource;
use Modules\CentroQuirurgico\Http\Resources\FirmaResource;
use Modules\ConsultaExterna\Http\Resources\AtencionFuaResource;

class AtencionResource extends JsonResource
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
            'IdAtencion' => $this->IdAtencion,
            'IdCuentaAtencion' => $this->IdCuentaAtencion,
            'IdTipoServicio' => $this->IdTipoServicio,
            'IdPaciente' => $this->IdPaciente,
            'Paciente' => $this->Paciente->ApellidosNombres,
            'NroHistoriaClinica' => $this->Paciente->NroHistoriaClinica,
            'NroDocumento' => $this->Paciente->NroDocumento,
            'FechaNacimiento' => $this->Paciente->FechaNacimiento,
            'FechaIngreso' => $this->FechaIngreso,
            'FechaEgreso' => $this->FechaEgreso,
            'TieneAlta' => $this->TieneAlta,

            'TipoNumeracion' => $this->Paciente->TipoNumeracion->Descripcion,
            'Plan' => $this->FuenteFinanciamiento->Descripcion,
            'IdFuenteFinanciamiento' => $this->idFuenteFinanciamiento,
            'IdEstado' => $this->idEstadoAtencion,
            'Estado' => $this->Estado->Descripcion,
            'EstadoColor' => $this->Estado->Color,


            // CALCULADOS
            'FechaHoraIngreso' => $this->FechaHoraIngreso,

            // RELACIONES
            'IdServicioIngreso' => $this->IdServicioIngreso,
            'ServicioIngreso' => $this->ServicioIngreso->Nombre,
            'GeneraOrdenTerapia' => $this->ServicioIngreso->GeneraOrdenTerapia ?? null,
   
            
            'IdEstadoCuenta' => $this->Cuenta->IdEstado,
            'EstadoCuenta' => $this->Cuenta->Estado->Descripcion,
            'EstadoCuentaColor' => $this->Cuenta->Estado->Color,

            'IdUsuarioCrea' => $this->Cuenta->IdUsuarioCrea,
            'IdUsuarioModifica' => $this->Cuenta->IdUsuarioModifica,
            // 'UsuarioCrea' => $this->Cuenta->UsuarioCrea->ApellidosNombres,
            // 'UsuarioModifica' => $this->Cuenta->UsuarioModifica->Usuario,
            'IdFua' => $this->Fua->IdFua?? null,
            'IdEstadoFua' => $this->Fua->IdEstado?? null,
            'Fua' => new AtencionFuaResource($this->Fua),


            'FechaTriaje' => $this->AtencionCe->TriajeFecha,
            'IdMedicoIngreso' => $this->IdMedicoIngreso,
            'MedicoIngreso' => $this->MedicoIngreso->Empleado->ApellidosNombres,
            'Firma' => FirmaResource::make($this->Firma),
            'EsOrigenReferencia' => $this->IdOrigenAtencion == OrigenAtencion::CONSULTA_EXTERNA_REFERENCIA,
            'EsRecibidoRefcon' => isset($this->DatosAdicionales->RecibirPacienteRefcon->IdRecibirReferenciaPaciente),
            'GeneraCitaRefcon' => $this->ServicioIngreso->GeneraCitaRefcon,
            'EstadoHis' =>  $this->HisAtencion->Estado,
            
            'Procedimientos' => $this->procedimientos->map(function ($proc) {
                return [
                    'IdAtencionProcedimiento' => $proc->IdAtencionProcedimiento,
                    'Descripcion' => $proc->producto->Nombre ?? null,
                    'Codigo' => $proc->producto->Codigo ?? null,
                    'IdProducto' => $proc->IdProducto ?? null,
                    'IdAtencion' => $proc->IdAtencion ?? null,
                ];
            }),
        ];
    }
}
