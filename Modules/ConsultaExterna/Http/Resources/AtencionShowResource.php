<?php

namespace Modules\ConsultaExterna\Http\Resources;

use App\SIGH\Models\Common\Paciente;
use Modules\His\Models\OtraActividad;
use Illuminate\Http\Resources\Json\JsonResource;
use Modules\Common\Http\Resources\RecetaFarmResource;
use Modules\Common\Http\Resources\RecetaServResource;
use Modules\His\Http\Resources\OtraActividadResource;

use Modules\Common\Http\Resources\AtencionFileResource;
use Modules\Emergencia\Http\Resources\EstanciaResource;
use Modules\Odonto\Http\Resources\EvaluacionShowResource;
use Modules\Emergencia\Http\Resources\PacienteShowResource;
use Modules\Common\Http\Resources\InterconsultaShowResource;
use Modules\Common\Http\Resources\InterconsultaOldShowResource;
use Modules\Rehabilitacion\Http\Resources\OrdenTerapiaResource;
use Modules\Common\Http\Resources\SolicitudProcedimientoResource;
use Modules\ConsultaExterna\Http\Resources\Antecedentes\AntecedenteResource;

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
            'GeneraOrdenTerapia' => $this->ServicioIngreso->GeneraOrdenTerapia ?? null,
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
            'RecienNacido' => $this->DatosAdicionales->RecienNacido,
            'NombreAcompaniante' => $this->DatosAdicionales->NombreAcompaniante,
            'EdadText' => $this->EdadText,
            'IdRecetaV'=> $this->IdRecetaV,
            'IdAtencionV'=>$this->IdAtencionV,

            // FINANCIAMIENTO
            'IdFuenteFinanciamiento' => $this->idFuenteFinanciamiento,
            //'idFuenteFinanciamiento' => $this->idFuenteFinanciamiento,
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
            'UsaModuloMaterno' => $this->ServicioIngreso->UsaModuloMaterno,
            'EsAnatomiaPatologica' => $this->ServicioIngreso->EsAnatomiaPatologica,
            'UsaModuloOdontologico' => $this->ServicioIngreso->UsaModuloOdontologico,
            'RegistraCondicionMaterna' => $this->ServicioIngreso->RegistraCondicionMaterna,
            'TieneDatosAdicionales' => $this->DatosAdicionales->idAtencion != null,
            'CodigoPrestacionSISFUA' => $this->SisFua->FuaCodigoPrestacion ?? null,
            'CodigoPrestacionServicio' => $this->ServicioIngreso->CodigoPrestacional->FuaCodigoPrestacion ?? null,

            // Causas externas de morvilidad
            'IdCausaExternaMorbilidad' => $this->AtencionEmergencia->IdCausaExternaMorbilidad,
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

            'CausaExternaMorbilidad' => $this->AtencionEmergencia->CausaExternaMorbilidad->Descripcion,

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
            'Antecedentes' => AntecedenteResource::collection($this->Antecedentes),

            'RecetasFarm' =>  RecetaFarmResource::collection($this->RecetasFarm),

            'RecetasServ' =>  RecetaServResource::collection($this->RecetasServ),

            'Interconsultas' => InterconsultaShowResource::collection($this->AtencionInterconsultas),
            'InterconsultasOld' => InterconsultaOldShowResource::collection($this->solicitudesEspecialidades),
            'Files'             => AtencionFileResource::collection($this->files),

            'Egreso' => new EgresoResource($this),
            // 'Antecedentes' => new AntecedentesResource($this),
            // 'Anamnesis' => new AnamnesisResource($this),
            // 'ExamenFisico' => new ExamenFisicoResource($this),
            'SolicitudesProcedimientos' => SolicitudProcedimientoResource::collection($this->SolicitudesProcedimientos),

            'Triaje' => new TriajeCeResource($this->atencionCe),

            'OrdenesTerapias' => OrdenTerapiaResource::collection($this->OrdenesTerapias),

            'Procedimientos' => AtencionProcedimientoResource::collection($this->Procedimientos),

            'Consulta' => new ConsultaResource($this),

            'IdFua' => $this->Fua->IdFua?? null,
            'IdEstadoFua' => $this->Fua->IdEstado?? null,

            //ESTANCIA ACTUAL
            // 'EstanciaActual' => new EstanciaResource($this->EstanciaActual),
            'EstanciaActual' => $this->EstanciaActual,

            'IdTipoCondicionAlEstab' => $this->IdTipoCondicionALEstab? : Paciente::calCondEstab($this->IdPaciente, $this->FechaHoraIngreso, $this->IdAtencion),
            'IdTipoCondicionAlServicio' => $this->IdTipoCondicionAlServicio ? : Paciente::calCondServ($this->IdPaciente, $this->FechaHoraIngreso, $this->IdAtencion, $this->IdServicioIngreso),
            'OdontoEvaluacion' => EvaluacionShowResource::make($this->ultimaOdontoEvaluacion),

            //OTRAS ACTIVIDADES HIS
            'OtrasActividades' => OtraActividadResource::collection($this->OtrasActividades),
            'HisProgramas'=> $this->ServicioIngreso->HisProgramas,

            'IdReporteHistoriaCe' => $this->ReporteHistoriaCe->Firmado? $this->ReporteHistoriaCe->IdDoc: null,

            'Contrareferencia' => new AtencionContrareferenciaResource($this->Contrareferencia),
            'Referencia' => new AtencionReferenciaResource($this->Referencia),
            'Fua' => new AtencionFuaResource($this->Fua),
            'HistoriaCe' => new AtencionHistoriaCeResource($this),

            'NroReferenciaOrigen' => $this->DatosAdicionales->NroReferenciaOrigen,
            'His' => new AtencionHisResource($this->HisAtencion),
        ];
    }

}
