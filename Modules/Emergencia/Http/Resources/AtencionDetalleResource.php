<?php

namespace Modules\Emergencia\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class AtencionDetalleResource extends JsonResource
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
            'registro' => $this->registro(),
            'financiamiento' => $this->financiamiento(),
            'referencia' => $this->referencia(),
            'paciente' => $this->paciente(),
            'causas' => $this->causas(),
            'DiagnosticosIngreso' => $this->diagnosticos->map(function($x) {
                return [
                    'IdAtencionDiagnostico' => $x->IdAtencionDiagnostico,
                    'IdAtencion' => $x->IdAtencion,
                    'IdDiagnostico' => $x->IdDiagnostico,
                    'IdClasificacionDx' => $x->IdClasificacionDx,
                    'IdSubclasificacionDx' => $x->IdSubclasificacionDx,
                    'labConfHIS' => $x->labConfHIS,
                    'CodigoCIE10' => $x->diagnostico->CodigoCIE10,
                    'Descripcion' => $x->diagnostico->Descripcion,
                ];
            }),

            'estancias' => $this->estancias(),
            'ocupaciones' => $this->ocupaciones(),
        ];
    }

    public function ocupaciones()
    {
        return $this->estancias->where('IdCama', '<>', $this->IdCama)->map(function($estancia) {
            return [
                'IdServicio' => $estancia->IdServicio,
                'CodigoServicio' => $estancia->servicio->Codigo,
                'NombreServicio' => $estancia->servicio->Nombre,
                'IdMedicoOrdenaOrigen' => $estancia->IdMedicoOrdenaOrigen,
                'NombreMedico' => $estancia->medicoOrdenaOrigen? $estancia->medicoOrdenaOrigen->empleado->apellidosNombres: null,
                'FechaOcupacion' => $estancia->FechaOcupacion->format('Y-m-d'),
                'HoraOcupacion' => $estancia->HoraOcupacion,
                'FechaDesocupacion' => $estancia->FechaDesocupacion,
                'HoraDesocupacion' => $estancia->HoraDesocupacion,
                'IdCama' => $estancia->IdCama,
                'CodigoCama' => $estancia->cama? $estancia->cama->Codigo: null,
                'IdMedicoOrdena' => $estancia->IdMedicoOrdena,
                'NombreMedicoOrdena' => $estancia->medicoOrdena? $estancia->medicoOrdena->empleado->apellidosNombres: null, // medico que recibe
                // IdDiagnostico: null,
                // IdDiagDescripcion: null,
            ];
        })->toArray();
    }

    public function estancias()
    {
        return $this->estancias->map(function($estancia) {
            return [
                'IdServicio' => $estancia->IdServicio,
                'CodigoServicio' => $estancia->servicio->Codigo,
                'NombreServicio' => $estancia->servicio->Nombre,
                'IdMedicoOrdenaOrigen' => $estancia->IdMedicoOrdenaOrigen,
                'NombreMedico' => $estancia->medicoOrdenaOrigen? $estancia->medicoOrdenaOrigen->empleado->apellidosNombres: null,
                'FechaOcupacion' => $estancia->FechaOcupacion,
                'HoraOcupacion' => $estancia->HoraOcupacion,
                'FechaDesocupacion' => $estancia->FechaDesocupacion,
                'HoraDesocupacion' => $estancia->HoraDesocupacion,
                'IdCama' => $estancia->IdCama,
                'CodigoCama' => $estancia->cama? $estancia->cama->Codigo: null,
                'IdMedicoOrdena' => $estancia->IdMedicoOrdena,
                'NombreMedicoOrdena' => $estancia->medicoOrdena? $estancia->medicoOrdena->empleado->apellidosNombres: null, // medico que recibe
                // IdDiagnostico: null,
                // IdDiagDescripcion: null,
            ];
        });
    }

    public function registro()
    {
        return [
            'IdAtencion' => $this->IdAtencion,
            'IdCuentaAtencion' => $this->IdCuentaAtencion,
            'IdAtencionEmergencia' => $this->atencionEmergencia->IdAtencionEmergencia,


            'IdTipoServicio' => $this->IdTipoServicio,

            'IdOrigenAtencion' => $this->IdOrigenAtencion,
            'NombreServicioIngreso' => $this->servicioIngreso->Nombre,
            'CodigoServicioIngreso' => $this->servicioIngreso->Codigo,
            'IdServicioIngreso' => $this->IdServicioIngreso,

            'FechaIngreso' => $this->FechaIngreso->format('Y-m-d'),
            'HoraIngreso' => $this->HoraIngreso,
            'IdTipoGravedad' => $this->IdTipoGravedad,
            'NombreMedicoIngreso' => $this->medicoIngreso->empleado->apellidosNombres,
            'CodigoMedicoIngreso' => $this->medicoIngreso->empleado->CodigoPlanilla,
            'IdMedicoIngreso' => $this->IdMedicoIngreso,
            'Edad' => $this->Edad,
            'IdTipoEdad' => $this->IdTipoEdad,
            'RecienNacido' => $this->RecienNacido,
            'comoLLego' => $this->atencionEmergencia->comoLlego,
            'tipoAtencion' => $this->atencionEmergencia->tipoAtencion,
            'idEstadoLlegada' => $this->atencionEmergencia->idEstadoLlegada,
            'IdCamaIngreso' => $this->IdCamaIngreso,
            'CodigoCamaIngreso' => null,
            'IdEspecialidadMedico' => $this->IdEspecialidadMedico,
            'IdServicioEgreso' => $this->IdServicioEgreso,
            'IdEspecialidadIngreso' => $this->servicioIngreso->IdEspecialidad,
            'IdEspecialidadEgreso' => $this->servicioEgreso? $this->servicioEgreso->IdEspecialidad: null,
        ];
    }

    public function financiamiento()
    {
        return [
            'IdFuenteFinanciamiento' => $this->idFuenteFinanciamiento,
            'IdFormaPago' => $this->IdFormaPago,
            'CodigoPrestacion' => $this->datosAdicionales->FuaCodigoPrestacion,
            // 'numero_afiliacion_sis' => $this->numero_afiliacion_sis,
            'IdSiasis' => $this->datosAdicionales->IdSiaSis,
            'CodigoEstablAdscripcion' => $this->datosAdicionales->CodigoEstablAdscripcion,
        ];
    }

    public function referencia()
    {
        return [
            'IdTipoReferenciaOrigen' => $this->datosAdicionales->IdTipoReferenciaOrigen,
            'NroReferenciaOrigen' => $this->datosAdicionales->NroReferenciaOrigen,
            'referenciaOservicio' => $this->datosAdicionales->referenciaOservicio,
            'CodigoEstablecimientoOrigen' => needle($this->datosAdicionales->establecimientoOrigen)->Codigo,
            'NombreEstablecimientoOrigen' => needle($this->datosAdicionales->establecimientoOrigen)->Nombre,
            'IdEstablecimientoOrigen' => $this->datosAdicionales->IdEstablecimientoOrigen,
            'NombreMedicoReferencia' => null,
            'CodigoMedicoReferencia' => null,
        ];
    }

    public function causas()
    {
        return [
            'IdCausaExternaMorbilidad' => $this->atencionEmergencia->IdCausaExternaMorbilidad,
            'IdLugarEvento' => $this->atencionEmergencia->IdLugarEvento,
            'IdTipoEvento' => $this->atencionEmergencia->IdTipoEvento,
            'IdSeguridad' => $this->atencionEmergencia->IdSeguridad,
            'IdRelacionAgresorVictima' => $this->atencionEmergencia->IdRelacionAgresorVictima,
            'IdClaseAccidente' => $this->atencionEmergencia->IdClaseAccidente,
            'IdTipoVehiculo' => $this->atencionEmergencia->IdTipoVehiculo,
            'IdTipoTransporte' => $this->atencionEmergencia->IdTipoTransporte,
            'IdUbicacionLesionado' => $this->atencionEmergencia->IdUbicacionLesionado,
            'IdPosicionLesionadoALAB' => $this->atencionEmergencia->IdPosicionLesionadoALAB,
            'IdGrupoOcupacionalALAB' => $this->atencionEmergencia->IdGrupoOcupacionalALAB,
            'IdTipoAgenteAGAN' => $this->atencionEmergencia->IdTipoAgenteAGAN,
        ];
    }

    public function paciente(){
        return [
            'historia' => [
                'nn' => false,
                'IdDocIdentidad' => $this->paciente->IdDocIdentidad,
                'NroDocumento' => $this->paciente->NroDocumento,
                'IdTipoNumeracion' => $this->paciente->historia->IdTipoNumeracion,
                'NroHistoriaClinica' => $this->paciente->historia->NroHistoriaClinica,
                'FechaCreacion' => $this->paciente->historia->FechaCreacion->format('Y-m-d'),
            ],
            'datos' => [
                'IdPaciente' => $this->paciente->IdPaciente,
                'ApellidoPaterno' => $this->paciente->ApellidoPaterno,
                'ApellidoMaterno' => $this->paciente->ApellidoMaterno,
                'PrimerNombre' => $this->paciente->PrimerNombre,
                'SegundoNombre' => $this->paciente->SegundoNombre,
                'TercerNombre' => $this->paciente->TercerNombre,
                'FechaNacimiento' => $this->paciente->FechaNacimiento->format('Y-m-d'),
                'HoraNacimiento' => $this->paciente->FechaNacimiento->format('H:i'),
                'IdTipoSexo' => $this->paciente->IdTipoSexo,
                'NroOrdenHijo' => $this->paciente->NroOrdenHijo,
                'IdEtnia' => $this->paciente->IdEtnia,
                'IdIdioma' => $this->paciente->IdIdioma,
                'Observaciones' => $this->paciente->Observaciones,
                'IdEstadoCivil' => $this->paciente->IdEstadoCivil,
                'IdGradoInstruccion' => $this->paciente->IdGradoInstruccion,
                'Telefono' => $this->paciente->Telefono,
                'IdProcedencia' => $this->paciente->IdProcedencia,
                'IdTipoOcupacion' => $this->paciente->IdTipoOcupacion,
                'Email' => $this->paciente->Email,
                'NombrePadre' => $this->paciente->NombrePadre,
            ],
            'tutor' => [
                'TutorTipoDocumento' => $this->paciente->madreTipoDocumento,
                'TutorDocumento' => $this->paciente->madreDocumento,
                'TutorApellidoPaterno' => $this->paciente->madreApellidoPaterno,
                'TutorApellidoMaterno' => $this->paciente->madreApellidoMaterno,
                'TutorPrimerNombre' => $this->paciente->madrePrimerNombre,
                'TutorSegundoNombre' => $this->paciente->madreSegundoNombre,
            ],
            'ubigeo' => [
                'IdDepartamentoDomicilio' => $this->paciente->IdDepartamentoDomicilio,
                'IdProvinciaDomicilio' => $this->paciente->IdProvinciaDomicilio,
                'IdDistritoDomicilio' => $this->paciente->IdDistritoDomicilio,
                'IdCentroPobladoDomicilio' => $this->paciente->IdCentroPobladoDomicilio,
                'IdPaisDomicilio' => $this->paciente->IdPaisDomicilio,
                'DireccionDomicilio' => $this->paciente->DireccionDomicilio,
                'IdDepartamentoProcedencia' => $this->paciente->IdDepartamentoProcedencia,
                'IdProvinciaProcedencia' => $this->paciente->IdProvinciaProcedencia,
                'IdDistritoProcedencia' => $this->paciente->IdDistritoProcedencia,
                'IdCentroPobladoProcedencia' => $this->paciente->IdCentroPobladoProcedencia,
                'IdPaisProcedencia' => $this->paciente->IdPaisProcedencia,
                'IdDepartamentoNacimiento' => $this->paciente->IdDepartamentoNacimiento,
                'IdProvinciaNacimiento' => $this->paciente->IdProvinciaNacimiento,
                'IdDistritoNacimiento' => $this->paciente->IdDistritoNacimiento,
                'IdCentroPobladoNacimiento' => $this->paciente->IdCentroPobladoNacimiento,
                'IdPaisNacimiento' => $this->paciente->IdPaisNacimiento,
            ],
        ];
    }

    // registro: {
    //     IdTipoServicio: '2',
    //     IdOrigenAtencion: null,
    //     NombreServicioIngreso: null,
    //     CodigoServicioIngreso: null,
    //     IdServicioIngreso: null,
    //     FechaIngreso: this.$moment().format('YYYY-MM-DD'),
    //     HoraIngreso: this.$moment().format('HH:mm'),
    //     IdTipoGravedad: "1",
    //     NombreMedicoIngreso: null,
    //     CodigoMedicoIngreso: null,
    //     IdMedicoIngreso: null,
    //     Edad: null,
    //     IdTipoEdad: null,
    //     RecienNacido: false,
    //     ComoLLego: 1, // Caminando
    //     tipo_atencion: 'Emergencia',
    //     EstadoLLego: 1, // Despierto
    //     IdCamaIngreso: null,
    //     CodigoCamaIngreso: null,
    //     //variables de control de proceso
    //     IdEspecialidad: null,
    //     IdProductoServicio: null,
    // },

    // financiamiento: {},

    // referencia: {},

    // // footer
    // acompanante_nombre: null,
    // acompanante_dni: null,
    // numero_cuenta: null,
    // numero_orden_pago: null,
    // numero_emergencia: null,

    // causas: {},

    // paciente: {}
}
