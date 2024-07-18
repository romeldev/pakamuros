<?php

namespace Modules\Emergencia\Http\Resources;

use App\SIGH\Models\Maestra\TipoReferencia;
use Illuminate\Http\Resources\Json\JsonResource;

use Modules\Emergencia\Http\Resources\PacienteResource;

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
            'RecienNacido' => $this->DatosAdicionales->RecienNacido,
            'IdCamaIngreso' => $this->IdCamaIngreso,
            'IdTipoGravedad' => $this->IdTipoGravedad,
            'NombreAcompaniante' => $this->DatosAdicionales->NombreAcompaniante,
            'IdEstadoCuenta' => $this->Cuenta->IdEstado,
            'IdEstadoAtencion' => $this->IdEstado,

            // FINANCIAMIENTO
            'IdFuenteFinanciamiento' => $this->idFuenteFinanciamiento,
            // 'IdFormaPago' => $this->IdFormaPago,
            'IdTipoFinanciamiento' => $this->IdTipoFinanciamiento,
            'CodigoPrestacion' => $this->DatosAdicionales->FuaCodigoPrestacion, //datos adicionales

            'IdSiaSis' => $this->DatosAdicionales->IdSiaSis,
            'CodigoEstablAdscripcion' => null,

            // REFERENCIA
            'IdTipoReferenciaOrigen' => $this->DatosAdicionales->IdTipoReferenciaOrigen,
            'IdEstablecimientoOrigen' => $this->DatosAdicionales->IdTipoReferenciaOrigen==TipoReferencia::MINSA? $this->DatosAdicionales->IdEstablecimientoOrigen: $this->DatosAdicionales->IdEstablecimientoNoMinsaOrigen,
            'NroReferenciaOrigen' => $this->DatosAdicionales->NroReferenciaOrigen,
            'EstablecimientoOrigen' => $this->getEstablecimientoOrigen(),
            'FechaReferencia' => $this->DatosAdicionales->FechaReferencia,

            // 'IdTriajeIngreso' => $this->triajeIngreso->id,
            'IdTriaje' => $this->triajeIngreso->IdTriaje,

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


            'Paciente' => new PacienteResource($this->Paciente),

            'Filiacion' => $this->getFiliacion(),

            'IdFua' => $this->Fua->IdFua?? null,
            'IdEstadoFua' => $this->Fua->IdEstado?? null,
            
            'DiagnosticosIngreso' => $this->DiagnosticosIngreso->map(function($dx) {
                return [
                    'IdDiagnostico' => $dx->IdDiagnostico,
                    'Codigo' => $dx->Diagnostico->Codigo,
                    'Descripcion' => $dx->Diagnostico->Descripcion,
                    'IdOrden' => (int) $dx->IdOrden,
                    'Orden' => $dx->Orden->Descripcion,
                    'IdTipo' => (int) $dx->IdTipo,
                    'Tipo' => $dx->Tipo->Descripcion,
                ];
            }),
        ];
    }

    public function getEstablecimientoOrigen()
    {
        $establecimientoOrigen = null;
        if($this->DatosAdicionales->IdTipoReferenciaOrigen) {
            $establecimientoOrigen = $this->DatosAdicionales->IdTipoReferenciaOrigen==TipoReferencia::MINSA
            ? $this->DatosAdicionales->EstablecimientoOrigen->Codigo.' - '.$this->DatosAdicionales->EstablecimientoOrigen->Nombre
            : $this->DatosAdicionales->EstablecimientoNoMinsaOrigen->Codigo.' - '.$this->DatosAdicionales->EstablecimientoNoMinsaOrigen->Nombre;
        }

        return $establecimientoOrigen;
    }
    
    public function getFiliacion()
    {
        $filiacion = [
            'IdSiaSis' => null,
            'CodigoAsegurado' => null,
            'CodigoEstab' => null,
            'UbicacionEstab' => null,
            'DescripcionEstab' => null,
            'Estado' => null,
            'FechaCaducidad' => null,
            'DescripcionEstab' => null,
        ];
        if($this->DatosAdicionales->IdSiaSis){
            $filiacion = [
                'IdSiaSis' => $this->DatosAdicionales->IdSiaSis,
                'CodigoAsegurado' => $this->DatosAdicionales->SisFiliacion->CodigoAsegurado,
                'CodigoEstab' => $this->DatosAdicionales->SisFiliacion->CodigoEstab,
                'Estado' => $this->DatosAdicionales->SisFiliacion->Estado,
                'FechaCaducidad' => $this->DatosAdicionales->SisFiliacion->FechaCaducidad,
                'DescripcionEstab' => $this->DatosAdicionales->SisFiliacion->EstablecimientoAdscrito->Nombre,
                'UbicacionEstab' => $this->DatosAdicionales->SisFiliacion->EstablecimientoAdscrito->Distrito->Descripcion,
            ];
        }
        return $filiacion;
    }

}
