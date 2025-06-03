<?php

namespace Modules\Imagenologia\Http\Resources;

use App\SIGH\Models\Common\Paciente;
use Illuminate\Http\Resources\Json\JsonResource;
use Modules\Common\Http\Resources\RecetaFarmResource;
use Modules\ConsultaExterna\Http\Resources\AtencionContrareferenciaResource;
use Modules\ConsultaExterna\Http\Resources\AtencionDiagnosticoResource;
use Modules\ConsultaExterna\Http\Resources\AtencionFuaResource;
use Modules\ConsultaExterna\Http\Resources\AtencionHistoriaCeResource;
use Modules\ConsultaExterna\Http\Resources\AtencionProcedimientoResource;
use Modules\ConsultaExterna\Http\Resources\EgresoResource;
use Modules\ConsultaExterna\Http\Resources\TriajeCeResource;
use Modules\Emergencia\Http\Resources\PacienteShowResource;

class AtencionShowResource extends JsonResource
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
            'IdPaciente' => $this->IdPaciente,
            'IdCuenta' => $this->IdCuenta,
            'IdCuentaAtencion' => $this->IdCuentaAtencion,
            'IdTipoServicio' => $this->IdTipoServicio,
            'IdOrigenAtencion' => $this->IdOrigenAtencion,
            'IdServicioIngreso' => $this->IdServicioIngreso,
            'IdEstado' => $this->idEstadoAtencion,
            'IdEstadoCuenta' => $this->Cuenta->IdEstado,
            'IdPuntoCargaSI' => $this->ServicioIngreso->PuntoCarga->IdPuntoCarga,
            'FechaHoraIngreso' => $this->FechaHoraIngreso,
            'FechaHoraEgreso' => $this->FechaHoraEgreso,
            'IdMedicoIngreso' => $this->IdMedicoIngreso,
            'Edad' => $this->Edad,
            'IdTipoEdad' => $this->IdTipoEdad,
            'IdCamaIngreso' => $this->IdCamaIngreso,
            'IdTipoGravedad' => $this->IdTipoGravedad,
            //'RecienNacido' => $this->DatosAdicionales->RecienNacido,
            //'NombreAcompaniante' => $this->DatosAdicionales->NombreAcompaniante,
            'EdadText' => $this->EdadText,

            // FINANCIAMIENTO
            'IdFuenteFinanciamiento' => $this->idFuenteFinanciamiento,
            'IdTipoFinanciamiento' => $this->idTipoFinanciamiento,
            'IdFormaPago' => $this->IdFormaPago,
            'CodigoPrestacion' => $this->DatosAdicionales->FuaCodigoPrestacion ?? null,
            'IdSiaSis' => $this->DatosAdicionales->IdSiaSis,
            'CodigoEstablAdscripcion' => null,

            // REFERENCIA
            'IdTipoReferenciaOrigen' => $this->DatosAdicionales->IdTipoReferenciaOrigen,
            'NroReferenciaOrigen' => $this->DatosAdicionales->NroReferenciaOrigen,
            'IdEstablecimientoOrigen' => $this->DatosAdicionales->IdEstablecimientoOrigen,

            // Control
            'IdEspecialidad' => $this->IdEspecialidadMedico,
            'EsObservacionEmergencia' => $this->ServicioIngreso->EsObservacionEmergencia,
            'UsaFUA' => $this->ServicioIngreso->UsaFUA,
            'UsaGalenHos' => $this->ServicioIngreso->UsaGalenHos,
            'UsaModuloMaterno' => $this->ServicioIngreso->UsaModuloMaterno,//
            'RegistraCondicionMaterna' => $this->ServicioIngreso->RegistraCondicionMaterna,
            'TieneDatosAdicionales' => $this->DatosAdicionales->idAtencion != null,
            'CodigoPrestacionSISFUA' => $this->SisFua->FuaCodigoPrestacion ?? null,
            'CodigoPrestacionServicio' => $this->ServicioIngreso->CodigoPrestacional->FuaCodigoPrestacion ?? null,

            // Causas externas de morvilidad
            /*'IdCausaExternaMorbilidad' => $this->AtencionEmergencia->IdCausaExternaMorbilidad,
            'IdLugarEvento' => $this->AtencionEmergencia->IdLugarEvento,
            'IdTipoEvento' => $this->AtencionEmergencia->IdTipoEvento,
            'IdSeguridad' => $this->AtencionEmergencia->IdSeguridad,
            'IdRelacionAgresorVictima' => $this->AtencionEmergencia->IdRelacionAgresorVictima,
            'IdClaseAccidente' => $this->AtencionEmergencia->IdClaseAccidente,
            'IdTipoVehiculo' => $this->AtencionEmergencia->IdTipoVehiculo,
            'IdTipoTransporte' => $this->AtencionEmergencia->IdTipoTransporte,
            'IdUbicacionLesionado' => $this->AtencionEmergencia->IdUbicacionLesionado,
            'IdPosicionLesionadoALAB' => $this->AtencionEmergencia->IdPosicionLesionadoALAB,
            'IdGrupoOcupacionalALAB' => $this->AtencionEmergencia->IdGrupoOcupacionalALAB,
            'IdTipoAgenteAGAN' => $this->AtencionEmergencia->IdTipoAgenteAGAN,

            'CausaExternaMorbilidad' => $this->AtencionEmergencia->CausaExternaMorbilidad->Descripcion,*/

            // RELACIONES
            'TipoServicio' => $this->TipoServicio->Descripcion,
            'TipoServicioAbreviatura' => $this->TipoServicio->Abreviatura,
            'Origen' => $this->origen->Descripcion,
            'ServicioIngreso' => $this->ServicioIngreso->Nombre,
            'SincronizaLab'=>$this->ServicioIngreso->SincronizaLab,
            'MedicoIngreso' => needle($this->medicoIngreso->empleado)->ApellidosNombres,
            'Gravedad' => $this->gravedad->Descripcion,
            'EstablecimientoOrigen' => $this->DatosAdicionales->EstablecimientoOrigen->Nombre,
            'FuenteFinanciamiento' => $this->fuenteFinanciamiento->Descripcion,
            'TipoFinanciamiento' => $this->tipoFinanciamiento->Descripcion,
            'TipoReferenciaOrigen' => $this->DatosAdicionales->TipoReferenciaOrigen->Descripcion,
            'CodigoAsegurado' => $this->DatosAdicionales->SisFiliacion->CodigoAsegurado,

            'IdEspecialidadIngreso' => $this->ServicioIngreso->IdEspecialidad,

            'EstadoCuenta' => $this->Cuenta->Estado->Descripcion,
            'EstadoCuentaColor' => $this->Cuenta->Estado->Color,


            'Paciente' => new PacienteShowResource($this->Paciente),

            'Diagnosticos' => AtencionDiagnosticoResource::collection($this->AtencionDiagnosticos),
            'DiagnosticosEgreso' => AtencionDiagnosticoResource::collection($this->DiagnosticosEgreso2),
            'RecetasFarm' =>  RecetaFarmResource::collection($this->RecetasFarm),

            'Egreso' => new EgresoResource($this),

            'Triaje' => new TriajeCeResource($this->atencionCe),

            'Procedimientos' => AtencionProcedimientoResource::collection($this->Procedimientos),

            //'Consulta' => new ConsultaResource($this),

            'IdFua' => $this->Fua->IdFua?? null,
            'IdEstadoFua' => $this->Fua->IdEstado?? null,

            //ESTANCIA ACTUAL
            'EstanciaActual' => $this->EstanciaActual,

            'IdTipoCondicionAlEstab' => $this->IdTipoCondicionALEstab? : Paciente::calCondEstab($this->IdPaciente, $this->FechaHoraIngreso, $this->IdAtencion),
            'IdTipoCondicionAlServicio' => $this->IdTipoCondicionAlServicio ? : Paciente::calCondServ($this->IdPaciente, $this->FechaHoraIngreso, $this->IdAtencion, $this->IdServicioIngreso),

            'IdReporteHistoriaCe' => $this->ReporteHistoriaCe->Firmado? $this->ReporteHistoriaCe->IdDoc: null,

            'Contrareferencia' => new AtencionContrareferenciaResource($this->Contrareferencia),
            'Fua' => new AtencionFuaResource($this->Fua),
            'HistoriaCe' => new AtencionHistoriaCeResource($this),

            'NroReferenciaOrigen' => $this->DatosAdicionales->NroReferenciaOrigen,

            'AtencionSolicitud' => new AtencionSolicitudResource($this->AtencionSolicitud),
        ];
    }

}
