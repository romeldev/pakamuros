<?php

namespace Modules\Emergencia\Http\Resources;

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
            'RecienNacido' => $this->datosAdicionales->RecienNacido,
            'NombreAcompaniante' => $this->datosAdicionales->NombreAcompaniante,
            'EdadText' => $this->EdadText,

            // FINANCIAMIENTO
            'IdFuenteFinanciamiento' => $this->idFuenteFinanciamiento,
            'IdTipoFinanciamiento' => $this->idTipoFinanciamiento,
            'IdFormaPago' => $this->IdFormaPago,
            'CodigoPrestacion' => $this->datosAdicionales->FuaCodigoPrestacion,
            'IdSiaSis' => $this->datosAdicionales->IdSiaSis,
            'CodigoEstablAdscripcion' => null,

            // REFERENCIA
            'IdTipoReferenciaOrigen' => $this->datosAdicionales->IdTipoReferenciaOrigen,
            'NroReferenciaOrigen' => $this->datosAdicionales->NroReferenciaOrigen,
            'IdEstablecimientoOrigen' => $this->datosAdicionales->IdEstablecimientoOrigen,

            // Control
            'IdEspecialidad' => $this->IdEspecialidadMedico,
            'EsObservacionEmergencia' => $this->servicioIngreso->EsObservacionEmergencia,

            // Causas externas de morvilidad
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

            'CausaExternaMorbilidad' => $this->atencionEmergencia->causaExternaMorbilidad->Descripcion,
            // '_LugarEvento' => $this->atencionEmergencia->lugarEvento->Descripcion,
            // '_TipoEvento' => $this->atencionEmergencia->tipoEvento->Descripcion,
            // '_Seguridad' => $this->atencionEmergencia->seguridad->Descripcion,
            // '_RelacionAgresorVictima' => $this->atencionEmergencia->relacionAgresorVictima->Descripcion,
            // '_ClaseAccidente' => $this->atencionEmergencia->claseAccidente->Descripcion,
            // '_TipoVehiculo' => $this->atencionEmergencia->tipoVehiculo->Descripcion,
            // '_TipoTransporte' => $this->atencionEmergencia->tipoTransporte->Descripcion,
            // '_UbicacionLesionado' => $this->atencionEmergencia->ubicacionLesionado->Descripcion,
            // '_PosicionLesionadoALAB' => $this->atencionEmergencia->posicionLesionadoALAB->Descripcion,
            // '_GrupoOcupacionalALAB' => $this->atencionEmergencia->grupoOcupacionalALAB->Descripcion,
            // '_TipoAgenteAGAN' => $this->atencionEmergencia->tipoAgenteAGAN->Descripcion,

            // RELACIONES

            'TipoServicio' => $this->tipoServicio->Descripcion,
            'Origen' => $this->origen->Descripcion,
            'ServicioIngreso' => $this->servicioIngreso->Nombre,
            'MedicoIngreso' => needle($this->medicoIngreso->empleado)->ApellidosNombres,
            'Gravedad' => $this->gravedad->Descripcion,
            'EstablecimientoOrigen' => needle($this->datosAdicionales->establecimientoOrigen)->Nombre,
            'FuentaFinanciamiento' => $this->fuenteFinanciamiento->Descripcion,
            'TipoFinanciamiento' => $this->tipoFinanciamiento->Descripcion,
            'TipoReferenciaOrigen' => $this->datosAdicionales->tipoReferenciaOrigen->Descripcion,

            'estancias' => $this->estancias->map(function($estancia) {
                return [
                    'IdEstanciaHospitalaria' => $estancia->IdEstanciaHospitalaria,
                    'Secuencia' => $estancia->Secuencia,
                    'IdCama' => $estancia->IdCama,
                    'IdServicio' => $estancia->IdServicio,
                    'IdMedicoEnvia' => $estancia->IdMedicoEnvia,
                    'IdMedicoRecibe' => $estancia->IdMedicoRecibe,
                    'IdDiagnostico' => $estancia->IdDiagnostico,

                    'Cama' => $estancia->cama->Codigo,
                    'Servicio' => $estancia->servicio->Nombre,
                    'Diagnostico' => $estancia->diagnostico,
                    'MedicoEnvia' => $estancia->medicoEnvia->empleado->ApellidosNombres,
                    'MedicoRecibe' => $estancia->medicoRecibe->empleado->ApellidosNombres,
                ];
            }),

            'paciente' => new PacienteShowResource($this->paciente),
        ];
    }
}
