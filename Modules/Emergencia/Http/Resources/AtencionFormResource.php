<?php

namespace Modules\Emergencia\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class AtencionFormResource extends JsonResource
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
            'IdCuentaAtencion' => $this->IdCuentaAtencion,
            'IdTipoServicio' => $this->IdTipoServicio,
            'IdOrigenAtencion' => $this->IdOrigenAtencion,
            'IdServicioIngreso' => $this->IdServicioIngreso,
            'FechaHoraIngreso' => $this->FechaHoraIngreso,
            'IdMedicoIngreso' => $this->IdMedicoIngreso,
            'Edad' => $this->Edad,
            'IdTipoEdad' => $this->IdTipoEdad,
            'IdTipoSexo' => $this->paciente->IdTipoSexo,
            'RecienNacido' => $this->datosAdicionales->RecienNacido,
            'IdCamaIngreso' => $this->IdCamaIngreso,
            'IdTipoGravedad' => $this->IdTipoGravedad,
            'NombreAcompaniante' => $this->datosAdicionales->NombreAcompaniante,

            // FINANCIAMIENTO
            'IdFuenteFinanciamiento' => $this->idFuenteFinanciamiento,
            'IdFormaPago' => $this->IdFormaPago,
            'CodigoPrestacion' => $this->datosAdicionales->FuaCodigoPrestacion, //datos adicionales

            'IdSiaSis' => $this->datosAdicionales->IdSiaSis,
            'CodigoEstablAdscripcion' => null,

            // REFERENCIA
            'IdTipoReferenciaOrigen' => $this->datosAdicionales->IdTipoReferenciaOrigen,
            'NroReferenciaOrigen' => $this->datosAdicionales->NroReferenciaOrigen,
            'IdEstablecimientoOrigen' => $this->datosAdicionales->IdEstablecimientoOrigen,
            // 'IdTriajeIngreso' => $this->triajeIngreso->id,
            'IdTriaje' => $this->triajeIngreso->IdTriaje,

            'NombreEstablecimientoOrigen' => needle($this->datosAdicionales->establecimientoOrigen)->Nombre,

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
        ];
    }
}
