<?php

namespace Modules\AnatoPatologia\Http\Resources;

use App\SIGH\Models\Common\Paciente;
use App\SIGH\Models\Maestra\TipoServicio;
use Illuminate\Http\Resources\Json\JsonResource;
use Modules\ConsultaExterna\Http\Resources\AtencionContrareferenciaResource;
use Modules\ConsultaExterna\Http\Resources\AtencionFuaResource;
use Modules\AnatoPatologia\Http\Resources\AtencionProcedimientoResource;
use Modules\ConsultaExterna\Http\Resources\AtencionHisResource;
use Modules\ConsultaExterna\Http\Resources\AtencionReferenciaResource;
use Modules\ConsultaExterna\Http\Resources\EgresoResource;
use Modules\Emergencia\Http\Resources\AtencionDiagnosticoResource;
use Modules\Emergencia\Http\Resources\EstanciaResource;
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
    {   $EsAnato = $this->servicioIngreso->EsAnatomiaPatologica == 1;
        // $emerHosp = $this->EmerHosp ? ($this->IdTipoServicio == TipoServicio::EMERGENCIA ? $this->EmerHosp->AtencionH : $this->EmerHosp->AtencionE) : null;
        return [
            'IdAtencion' => $this->IdAtencion,
            'IdPaciente' => $this->IdPaciente,
            'IdCuenta' => $this->IdCuenta,
            'IdTipoServicio' => $this->IdTipoServicio,
            'IdPuntoCargaSI' => $this->ServicioIngreso->PuntoCarga->IdPuntoCarga,
            'IdOrigenAtencion' => $this->IdOrigenAtencion,
            'IdServicioIngreso' => $this->IdServicioIngreso,
            'ServicioEsAP' => $this->servicioIngreso->EsAnatomiaPatologica ?? null,
            'EsAnatomiaPatologica' => $this->servicioIngreso->EsAnatomiaPatologica ?? null,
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
            'Procedimientos' => AtencionProcedimientoResource::collection($this->Procedimientos),
            'Egreso' => $EsAnato ? new EgresoResource($this) : null,
            'IdFua' => $EsAnato ? $this->Fua->IdFua : null,
            'IdEstadoFua' => $EsAnato ? $this->Fua->IdEstado : null,
            'Contrareferencia' => $EsAnato ? new AtencionContrareferenciaResource($this->Contrareferencia) : null,
            'Referencia' => $EsAnato ? new AtencionReferenciaResource($this->Referencia) : null,
            'Fua' => $EsAnato ? new AtencionFuaResource($this->Fua) : null,
            'His' => new AtencionHisResource($this->HisAtencion),
            'IdTipoCondicionAlEstab' => $this->IdTipoCondicionALEstab? : Paciente::calCondEstab($this->IdPaciente, $this->FechaHoraIngreso, $this->IdAtencion),
            'IdTipoCondicionAlServicio' => $this->IdTipoCondicionAlServicio ? : Paciente::calCondServ($this->IdPaciente, $this->FechaHoraIngreso, $this->IdAtencion, $this->IdServicioIngreso),

            'Evoluciones' => $this->Evoluciones->map(function ($evolucion) {
                return [
                    'IdEvolucion' => $evolucion->IdEvolucion,
                    'IdServicio' => $evolucion->IdServicio,
                    'IdMedico' => $evolucion->IdMedico,
                    'Fecha' => $evolucion->Fecha,
                    'SecuenciaEstancia' => $evolucion->SecuenciaEstancia,
                    'Medico' => $evolucion->Medico->Empleado->ApellidosNombres,
                    'Prescripcion' => $evolucion->Prescripcion,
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

            //PARA MODULO DE ANATOMIA PATOLOGICA
            // 'Solicitudes' => SolicitudesResource::collection($this->SolicitudesAnato),
            // 'Procedimientos' => AtencionProcedimientoResource::collection($this->Procedimientos),
            // 'EmerHosp' => $emerHosp ? [
            //     'Atencion' => $emerHosp->only(['IdAtencion','IdPaciente','FechaHoraIngreso','FechaHoraEgreso']),
            //     'Estancias' => EstanciaResource::collection($emerHosp->Estancias->sortByDesc('Secuencia')),
            //     //'Evoluciones' => EvolucionInfoResource::collection($emerHosp->Evoluciones)->sortByDesc('IdEvolucion')->values()->toArray(),
            // ] : null
        ];
    }
}
