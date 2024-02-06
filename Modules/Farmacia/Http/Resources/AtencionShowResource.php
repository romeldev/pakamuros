<?php

namespace Modules\Farmacia\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;
use Modules\Common\Http\Resources\AtencionFileResource;
use Modules\Common\Http\Resources\EstanciaResource;
use Modules\Common\Http\Resources\InterconsultaOldShowResource;
use Modules\Common\Http\Resources\InterconsultaShowResource;
use Modules\Emergencia\Http\Resources\PacienteShowResource;

use Modules\Common\Http\Resources\RecetaFarmResource;
use Modules\Common\Http\Resources\RecetaServResource;
use Modules\Common\Http\Resources\SolicitudProcedimientoResource;
use Modules\ConsultaExterna\Http\Resources\AtencionDiagnosticoResource;
use Modules\ConsultaExterna\Http\Resources\AtencionProcedimientoResource;
use Modules\ConsultaExterna\Http\Resources\ConsultaResource;
use Modules\ConsultaExterna\Http\Resources\EgresoResource;
use Modules\ConsultaExterna\Http\Resources\TriajeCeResource;
use Modules\Rehabilitacion\Http\Resources\OrdenTerapiaResource;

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
        $ServicioActual = $this->EstanciaActual->Servicio ?? $this->ServicioIngreso;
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
            'IdMedicoIngreso' => $this->IdMedicoIngreso,
            'Edad' => $this->Edad,
            'IdTipoEdad' => $this->IdTipoEdad,
            'IdCamaIngreso' => $this->IdCamaIngreso,
            'IdTipoGravedad' => $this->IdTipoGravedad,
            'RecienNacido' => $this->DatosAdicionales->RecienNacido,
            'NombreAcompaniante' => $this->DatosAdicionales->NombreAcompaniante,
            'EdadText' => $this->EdadText,

            // FINANCIAMIENTO
            'IdFuenteFinanciamiento' => $this->idFuenteFinanciamiento,
            'IdTipoFinanciamiento' => $this->idTipoFinanciamiento,
            'IdFormaPago' => $this->IdFormaPago,
            'CodigoPrestacion' => $this->DatosAdicionales->FuaCodigoPrestacion,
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
            'MedicoIngreso' => needle($this->medicoIngreso->empleado)->ApellidosNombres,
            'Gravedad' => $this->gravedad->Descripcion,
            'EstablecimientoOrigen' => $this->DatosAdicionales->EstablecimientoOrigen->Nombre,
            'FuenteFinanciamiento' => $this->fuenteFinanciamiento->Descripcion,
            'TipoFinanciamiento' => $this->tipoFinanciamiento->Descripcion,
            'TipoVenta' =>  $this->tipoFinanciamiento->tipoVenta,
            'TipoReferenciaOrigen' => $this->DatosAdicionales->TipoReferenciaOrigen->Descripcion,
            'CodigoAsegurado' => $this->DatosAdicionales->SisFiliacion->CodigoAsegurado,

            'IdEspecialidadIngreso' => $this->ServicioIngreso->IdEspecialidad,

            'EstadoCuenta' => $this->Cuenta->Estado->Descripcion,
            'EstadoCuentaColor' => $this->Cuenta->Estado->Color,

            'Paciente' => new PacienteShowResource($this->Paciente),

            'Diagnosticos' => AtencionDiagnosticoResource::collection($this->AtencionDiagnosticos),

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

            'IdFua' => $this->Fua->IdFua ?? null,

            //ESTANCIA ACTUAL
            'EstanciaActual' => new EstanciaResource($this->EstanciaActual),
            //DATOS ACTUALES
            'DatosActuales' => [
                'IdServicio' => $ServicioActual->IdServicio,
                'Servicio' => $ServicioActual->Nombre,
                'IdTipoServicio' => $ServicioActual->IdTipoServicio,
                'TipoServicio' => $ServicioActual->TipoServicio->Descripcion,
                'TipoServicioAbreviatura' => $ServicioActual->TipoServicio->Abreviatura,
            ],
            'CuentaInfo' => implode(' ', [
                "F.ING:" . $this->FechaHoraIngreso->format('Y-m-d H:i'),
                "(" . $this->tipoFinanciamiento->Descripcion . ")",
                "(" . $this->Cuenta->Estado->Descripcion . ")",
                "(" . $ServicioActual->TipoServicio->Abreviatura . ")",
                "(" . $ServicioActual->Nombre . ")",
            ])
        ];
    }
}
