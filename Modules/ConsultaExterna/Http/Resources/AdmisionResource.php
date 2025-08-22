<?php

namespace Modules\ConsultaExterna\Http\Resources;

use App\SIGH\Models\Maestra\TipoReferencia;
use Illuminate\Http\Resources\Json\JsonResource;
use Modules\Emergencia\Http\Resources\PacienteResource;

class AdmisionResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
        $orderServicio = $this->OrdenServicioAdmisionCe;
    
        // Determinar el valor correcto de IdRecetaV según el tipo de servicio
        $idRecetaV = $this->IdRecetaV;
        $esTerapia = $this->ServicioIngreso->EsTerapia;
        
        if ($esTerapia) {
            // Obtener la primera orden de terapia relacionada
            $ordenTerapia = $this->ordenTerapia;
            
            if ($ordenTerapia) {
                $idRecetaV = $ordenTerapia->IdOrdenTerapia;
            }
        }

        // Determinar si mostrar diagnosticos y procedimientos
        $mostrarDetalles = $this->OrdenExterna || $idRecetaV;

        return [
            'IdAtencion' => $this->IdAtencion,
            'IdTipoServicio' => $this->IdTipoServicio,
            'IdOrigenAtencion' => $this->IdOrigenAtencion,
            'IdEspecialidad' => $this->IdEspecialidadMedico,
            'IdServicioIngreso' => $this->IdServicioIngreso,
            'SincronizaLab' => $this->ServicioIngreso->SincronizaLab,
            'IdMedicoIngreso' => $this->IdMedicoIngreso,
            'FechaIngreso' => $this->FechaIngreso,
            'HoraInicio' => $this->Cita->HoraInicio,
            'NombreSolicitante' =>$this->Cita->NombreSolicitante,
            'Telefono' =>$this->Cita->Telefono,
            'HoraFin' => $this->Cita->HoraFin,
            'IdTipoEdad' => $this->IdTipoEdad,
            'Edad' => $this->Edad,
            'Terapia' => $esTerapia,
            'IdRecetaV' => $idRecetaV,
            'GeneraOrden' => $this->ServicioIngreso->GeneraOrden,
            

            // Financiamiento:
            'IdFuenteFinanciamiento' => $this->idFuenteFinanciamiento,
            'IdTipoFinanciamiento' => $this->IdTipoFinanciamiento,
            'IdCuenta' => $this->IdCuentaAtencion,
            'IdOrdenPago' => $this->OrdenServicioAdmisionCe->IdOrden,

            // Referencia (datos adicionales):
            'IdReferenciaOrigen' => $this->DatosAdicionales->IdReferenciaOrigen,
            'IdTipoReferenciaOrigen' => $this->DatosAdicionales->IdTipoReferenciaOrigen,
            'IdEstablecimientoOrigen' => $this->DatosAdicionales->IdTipoReferenciaOrigen==TipoReferencia::MINSA? $this->DatosAdicionales->IdEstablecimientoOrigen: $this->DatosAdicionales->IdEstablecimientoNoMinsaOrigen,
            'NroReferenciaOrigen' => $this->DatosAdicionales->NroReferenciaOrigen,
            'FechaReferencia' => $this->Cita->FechaReferencia,
            'NroExpediente' => $this->DatosAdicionales->NroExpediente,
            'EstablecimientoOrigen' => $this->getEstablecimientoOrigen(),

            'IdProgramacion' => $this->Cita->IdProgramacion,

            'Paciente' => new PacienteResource($this->Paciente),

            'Filiacion' => $this->getFiliacion(),


            'EsCitaAdicional' => $this->Cita->EsCitaAdicional,
            'IdEstadoCuenta' => $this->Cuenta->IdEstado,
            'IdEstadoAtencion' => $this->idEstadoAtencion,
            'IdEstadoCita' => $this->Cita->IdEstadoCita,
            'IdProductoCita' => $this->Cita->IdProducto,
            'IdCita' => $this->Cita->IdCita,
            'IdEmpleadoPrueba' => $this->Cita->IdEmpleadoPrueba,
            'EsPrograma' => $this->Cita->EsPrograma,

            'IdFua' => $this->Fua->IdFua,

            'Diagnosticos' => $mostrarDetalles ? AdmisionDiagnosticoResource::collection($this->AdmisionDiagnosticos) : [],
            'Procedimientos' => $mostrarDetalles ? AdmisionProcedimientoResource::collection($this->AdmisionProcedimientos) : [],
            'OrdenExterna' => $this->OrdenExterna,
            'IntraExtraMural' => $this->IntraExtraMural,
            'Interconsulta' => $this->Interconsulta,
        ];
    }

    public function getEstablecimientoOrigen()
    {
        $establecimientoOrigen = null;
        if($this->DatosAdicionales->IdTipoReferenciaOrigen) {
            $establecimientoOrigen = $this->DatosAdicionales->IdTipoReferenciaOrigen==TipoReferencia::MINSA
            ? $this->DatosAdicionales->EstablecimientoOrigen->Codigo.' - '.$this->DatosAdicionales->EstablecimientoOrigen->Nombre
            : $this->DatosAdicionales->EstablecimientoNoMinsaOrigen->Codigo.' - '.$this->DatosAdicionales->EstablecimientoNoMinsaOrigen->Nombre;
        }

        return $establecimientoOrigen;
    }

    public function getFiliacion()
    {
        $filiacion = [
            'IdSiaSis' => null,
            'CodigoAsegurado' => null,
            'CodigoEstab' => null,
            'UbicacionEstab' => null,
            'DescripcionEstab' => null,
            'Estado' => null,
            'FechaCaducidad' => null,
            'DescripcionEstab' => null,
        ];
        if($this->DatosAdicionales->IdSiaSis){
            $filiacion = [
                'IdSiaSis' => $this->DatosAdicionales->IdSiaSis,
                'CodigoAsegurado' => $this->DatosAdicionales->SisFiliacion->CodigoAsegurado,
                'CodigoEstab' => $this->DatosAdicionales->SisFiliacion->CodigoEstab,
                'Estado' => $this->DatosAdicionales->SisFiliacion->Estado,
                'FechaCaducidad' => $this->DatosAdicionales->SisFiliacion->FechaCaducidad,
                'DescripcionEstab' => $this->DatosAdicionales->SisFiliacion->EstablecimientoAdscrito->Nombre,
                'UbicacionEstab' => $this->DatosAdicionales->SisFiliacion->EstablecimientoAdscrito->Distrito->Descripcion,
            ];
        }
        return $filiacion;
    }

}
