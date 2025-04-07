<?php

namespace Modules\Enfermeria\Http\Resources;

use App\SIGH\Models\Maestra\TipoServicio;
use Illuminate\Http\Resources\Json\JsonResource;
use Modules\Common\Http\Resources\RecetaFarmResource;
use Modules\Emergencia\Http\Resources\AtencionDiagnosticoResource;
use Modules\Emergencia\Http\Resources\EstanciaResource;
use Modules\Emergencia\Http\Resources\EvolucionDiagnosticoResource;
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
        $emerHosp = $this->EmerHosp ? ($this->IdTipoServicio == TipoServicio::EMERGENCIA ? $this->EmerHosp->AtencionH : $this->EmerHosp->AtencionE) : null;
        return [
            'IdAtencion' => $this->IdAtencion,
            'IdPaciente' => $this->IdPaciente,
            'IdCuenta' => $this->IdCuenta,
            'IdTipoServicio' => $this->IdTipoServicio,
            'IdOrigenAtencion' => $this->IdOrigenAtencion,
            'IdServicioIngreso' => $this->IdServicioIngreso,
            'IdEstado' => $this->idEstadoAtencion,
            'IdEstadoCuenta' => $this->Cuenta->IdEstado,
            'FechaHoraIngreso' => $this->FechaHoraIngreso,
            'IdMedicoIngreso' => $this->IdMedicoIngreso,
            'Edad' => $this->Edad,
            'IdTipoEdad' => $this->IdTipoEdad,
            'IdCamaIngreso' => $this->IdCamaIngreso,
            'IdTipoGravedad' => $this->IdTipoGravedad,
            'RecienNacido' => $this->DatosAdicionales->RecienNacido,
            'NombreAcompaniante' => $this->DatosAdicionales->NombreAcompaniante,
            'EdadText' => $this->EdadText,
            'TieneAlta' => $this->TieneAlta,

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
            'Origen' => $this->origen->Descripcion,
            'ServicioIngreso' => $this->ServicioIngreso->Nombre,
            'MedicoIngreso' => needle($this->medicoIngreso->empleado)->ApellidosNombres,
            'Gravedad' => $this->gravedad->Descripcion,
            'EstablecimientoOrigen' => $this->DatosAdicionales->EstablecimientoOrigen->Nombre,
            'FuenteFinanciamiento' => $this->fuenteFinanciamiento->Descripcion,
            'TipoFinanciamiento' => $this->tipoFinanciamiento->Descripcion,
            'TipoReferenciaOrigen' => $this->DatosAdicionales->TipoReferenciaOrigen->Descripcion,
            'CodigoAsegurado' => $this->DatosAdicionales->SisFiliacion->CodigoAsegurado,

            'EstadoCuenta' => $this->Cuenta->Estado->Descripcion,
            'EstadoCuentaColor' => $this->Cuenta->Estado->Color,

            'Estancias' => EstanciaResource::collection($this->Estancias->sortByDesc('Secuencia')),

            'Paciente' => new PacienteShowResource($this->Paciente),

            'Diagnosticos' => AtencionDiagnosticoResource::collection($this->AtencionDiagnosticos),

            'Evoluciones' => $this->Evoluciones->map(function ($evolucion) {
                return [
                    'IdEvolucion' => $evolucion->IdEvolucion,
                    'IdServicio' => $evolucion->IdServicio,
                    'IdMedico' => $evolucion->IdMedico,
                    'Fecha' => $evolucion->Fecha,
                    'SecuenciaEstancia' => $evolucion->SecuenciaEstancia,
                    'Medico' => $evolucion->Medico->Empleado->ApellidosNombres,
                    'Prescripcion' => $evolucion->Prescripcion,
                    'RecetasFarm' =>  RecetaFarmResource::collection($evolucion->RecetasFarm),
                    'Diagnosticos' => EvolucionDiagnosticoResource::collection($evolucion->EvolucionDiagnosticos),
                ];
            })->sortByDesc('IdEvolucion')->values()->all(),

            'EstanciaActual' => [
                'Secuencia' => $this->EstanciaActual->Secuencia,
                'IdServicio' => $this->EstanciaActual->IdServicio,
                'IdCama' => $this->EstanciaActual->IdCama,
                'LlegoAlServicio' => $this->EstanciaActual->LlegoAlServicio,
                'Servicio' => $this->EstanciaActual->Servicio->Nombre,
                'IdEstancia' => $this->EstanciaActual->IdEstanciaHospitalaria,
            ],

            'EmerHosp' => $emerHosp ? [
                'Atencion' => $emerHosp->only(['IdAtencion','IdPaciente','FechaHoraIngreso','FechaHoraEgreso']),
                'Estancias' => EstanciaResource::collection($emerHosp->Estancias->sortByDesc('Secuencia')),
                //'Evoluciones' => EvolucionInfoResource::collection($emerHosp->Evoluciones)->sortByDesc('IdEvolucion')->values()->toArray(),
            ] : null
        ];
    }
}
