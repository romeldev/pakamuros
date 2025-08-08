<?php

namespace Modules\Farmacia\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;
use Modules\Common\Http\Resources\EstanciaResource;
use Modules\ConsultaExterna\Http\Resources\ConsultaResource;
use Modules\ConsultaExterna\Http\Resources\EgresoResource;
use Modules\ConsultaExterna\Http\Resources\TriajeCeResource;

class AtencionHojaDevResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
        $ServicioActual = $this->ServicioIngreso;

        if($this->EstanciaActual->IdEstancia) {
            $ServicioActual = $this->EstanciaActual->Servicio;
        }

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
            'IdUsuarioMedicoIngreso' => optional($this->MedicoIngreso)->IdEmpleado,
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
            'Origen' => $this->Origen->Descripcion,
            'ServicioIngreso' => $this->ServicioIngreso->Nombre,
            'MedicoIngreso' => needle($this->MedicoIngreso->Empleado)->ApellidosNombres,
            'EstablecimientoOrigen' => $this->DatosAdicionales->EstablecimientoOrigen->Nombre,
            'FuenteFinanciamiento' => $this->FuenteFinanciamiento->Descripcion,
            'TipoFinanciamiento' => $this->TipoFinanciamiento->Descripcion,
            'GeneraReciboPago' =>  $this->TipoFinanciamiento->GeneraReciboPago,
            'GeneraPago' => $this->TipoFinanciamiento->GeneraPago,
            'TipoReferenciaOrigen' => $this->DatosAdicionales->TipoReferenciaOrigen->Descripcion,
            'CodigoAsegurado' => $this->DatosAdicionales->SisFiliacion->CodigoAsegurado,

            'IdEspecialidadIngreso' => $this->ServicioIngreso->IdEspecialidad,

            'EstadoCuenta' => $this->Cuenta->Estado->Descripcion,
            'EstadoCuentaColor' => $this->Cuenta->Estado->Color,

            'Paciente' => new PacienteShowResource($this->Paciente),
            'Egreso' => new EgresoResource($this),

            'Triaje' => new TriajeCeResource($this->atencionCe),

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
            'CuentaInfo' => $this->InfoText,
        ];
    }
}
