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
            'IdCuenta' => $this->IdCuenta,
            'IdTipoServicio' => $this->IdTipoServicio,
            'IdOrigenAtencion' => $this->IdOrigenAtencion,
            'IdServicioIngreso' => $this->IdServicioIngreso,
            'FechaHoraIngreso' => $this->FechaHoraIngreso,
            'IdMedicoIngreso' => $this->IdMedicoIngreso,
            'Edad' => $this->Edad,
            'IdTipoEdad' => $this->IdTipoEdad,
            'IdTipoSexo' => $this->Paciente->IdTipoSexo,
            'RecienNacido' => $this->DatosAdicionales->RecienNacido,
            'IdCamaIngreso' => $this->IdCamaIngreso,
            'IdTipoGravedad' => $this->IdTipoGravedad,
            'NombreAcompaniante' => $this->DatosAdicionales->NombreAcompaniante,
            'IdParentescoAcompaniante' => $this->DatosAdicionales->IdParentescoAcompaniante,
            'TelefonoAcompaniante' => $this->DatosAdicionales->TelefonoAcompaniante,
            'EmailAcompaniante' => $this->DatosAdicionales->EmailAcompaniante,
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

            // 'IdTriaje' => $this->triajeIngreso->IdTriaje,

            // Control
            'IdEspecialidad' => $this->IdEspecialidadMedico,
            'EsObservacionEmergencia' => $this->servicioIngreso->EsObservacionEmergencia,

            // Causas externas de morvilidad
            'Causas' => [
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
            ],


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

            'PacientePayload' => [
                'IdDocIdentidad' => $this->TriajeIngreso->Ingreso->IdDocIdentidad,
                'NroDocumento' => $this->TriajeIngreso->Ingreso->NroDocumento,
                'ApellidoMaterno' => $this->TriajeIngreso->Ingreso->ApellidoMaterno,
                'ApellidoPaterno' => $this->TriajeIngreso->Ingreso->ApellidoPaterno,
                'Nombres' => $this->TriajeIngreso->Ingreso->Nombres,
                'IdTipoEdad' => $this->TriajeIngreso->Ingreso->IdTipoEdad,
                'Edad' => $this->TriajeIngreso->Ingreso->Edad,
                'IdTipoSexo' => $this->TriajeIngreso->Ingreso->IdTipoSexo,
            ],

            'IdTriajeIngreso' => $this->IdTriajeIngreso,
            'IdCuentaOrigen' => $this->IdCuentaOrigen,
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
