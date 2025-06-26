<?php

namespace Modules\Emergencia\Http\Resources;

use App\SIGH\Models\Common\AtencionDiagnostico;
use App\SIGH\Models\Maestra\TipoServicio;
use Illuminate\Http\Resources\Json\JsonResource;

class AtencionInfoResource extends JsonResource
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
            'IdPaciente' => $this->IdPaciente,

            // ATENCION
            'IdAtencion' => $this->IdAtencion,
            'IdCuenta' => $this->IdCuenta,
            'IdTipoServicio' => $this->IdTipoServicio,
            'IdOrigenAtencion' => $this->IdOrigenAtencion,
            'IdServicioIngreso' => $this->IdServicioIngreso,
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
            
            'EsAnatomiaPatologica' => $this->servicioIngreso->EsAnatomiaPatologica ?? null,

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
            // '_LugarEvento' => $this->AtencionEmergencia->lugarEvento->Descripcion,
            // '_TipoEvento' => $this->AtencionEmergencia->tipoEvento->Descripcion,
            // '_Seguridad' => $this->AtencionEmergencia->seguridad->Descripcion,
            // '_RelacionAgresorVictima' => $this->AtencionEmergencia->relacionAgresorVictima->Descripcion,
            // '_ClaseAccidente' => $this->AtencionEmergencia->claseAccidente->Descripcion,
            // '_TipoVehiculo' => $this->AtencionEmergencia->tipoVehiculo->Descripcion,
            // '_TipoTransporte' => $this->AtencionEmergencia->tipoTransporte->Descripcion,
            // '_UbicacionLesionado' => $this->AtencionEmergencia->ubicacionLesionado->Descripcion,
            // '_PosicionLesionadoALAB' => $this->AtencionEmergencia->posicionLesionadoALAB->Descripcion,
            // '_GrupoOcupacionalALAB' => $this->AtencionEmergencia->grupoOcupacionalALAB->Descripcion,
            // '_TipoAgenteAGAN' => $this->AtencionEmergencia->tipoAgenteAGAN->Descripcion,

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

            'SvIngreso' => new SignosVitalesResource($this->triajeIngreso->Ingreso->SignosVitales),
            'Triaje' => $this->triajeIngreso->only([
                'IdTriaje',
                'MotivoConsulta',
            ]),

            'Estancias' => EstanciaResource::collection($this->Estancias->sortByDesc('Secuencia')),

            'Paciente' => new PacienteShowResource($this->Paciente),

            'Diagnosticos' => AtencionDiagnosticoResource::collection($this->AtencionDiagnosticos),

            'EstadoCuenta' => $this->Cuenta->Estado->Descripcion,
            'EstadoCuentaColor' => $this->Cuenta->Estado->Color,

            'IdEvolucionActual' => $this->EvolucionActual? $this->EvolucionActual->IdEvolucion : null,
            // 'Evoluciones' => $this->Evoluciones->map(function ($evolucion) {
            //     return [
            //         'IdEvolucion' => $evolucion->IdEvolucion,
            //         'IdServicio' => $evolucion->IdServicio,
            //         'IdMedico' => $evolucion->IdMedico,
            //         'Fecha' => $evolucion->Fecha,
            //         'SecuenciaEstancia' => $evolucion->SecuenciaEstancia,
            //         'Medico' => $evolucion->Medico->Empleado->ApellidosNombres,
            //         'Prescripcion' => $evolucion->Prescripcion,
            //     ];
            // })->sortByDesc('IdEvolucion')->values()->all(),


            'Evoluciones' => EvolucionInfoResource::collection($this->Evoluciones)->sortByDesc('IdEvolucion')->values()->toArray(),


            // alta

            'IdDestinoAtencion' => $this->IdDestinoAtencion,
            'IdTipoAlta' => $this->IdTipoAlta,
            'IdMedicoEgreso' => $this->IdMedicoEgreso,
            'IdCondicionAlta' => $this->IdCondicionAlta,
            'FechaHoraEgreso' => $this->FechaHoraEgreso,
            'FechaHoraEgresoAdm' => $this->FechaHoraEgresoAdministrativo,
            'IdCamaEgreso' => $this->IdCamaEgreso,
            'IdServicioEgreso' => $this->IdServicioEgreso,
            'MedicoEgreso' => $this->MedicoEgreso->Empleado->ApellidosNombres,
            'Pronostico' => $this->datosAdicionalesAlta->Pronostico,
            'RecomendacionesyTratamiento' => $this->datosAdicionalesAlta->RecomendacionesyTratamiento,
            'EnfermedadActual' => $this->datosAdicionalesAlta->EnfermedadActual,
            'NroActaDef' => $this->datosAdicionalesAlta->NroActaDef,
            'ProcQuirurgicos' => $this->datosAdicionalesAlta->ProcQuirurgicos,
            'ServicioEgreso' => $this->ServicioEgreso->Nombre,

            'Alta' => $this->FechaEgreso? new AltaResource($this->AtencionAlta): null,

            'EstanciaActual' => new EstanciaResource($this->EstanciaActual),
            
            'EmerHosp' => $emerHosp ? [
                'Atencion' => $emerHosp->only(['IdAtencion','IdPaciente','FechaHoraIngreso','FechaHoraEgreso','IdTipoServicio']),
                'Estancias' => EstanciaResource::collection($emerHosp->Estancias->sortByDesc('Secuencia')),
                'Evoluciones' => EvolucionInfoResource::collection($emerHosp->Evoluciones)->sortByDesc('IdEvolucion')->values()->toArray(),
            ] : null
        ];
    }
}
