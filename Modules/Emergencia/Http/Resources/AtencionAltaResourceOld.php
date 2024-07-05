<?php

namespace Modules\Emergencia\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class AtencionAltaResourceOld extends JsonResource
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
            'IdAtencion' => $this->IdAtencion,
            'IdCuenta' => $this->IdCuenta,
            'IdDestinoAtencion' => $this->IdDestinoAtencion,
            'IdCondicionAlta' => $this->IdCondicionAlta,
            'IdTipoAlta' => $this->IdTipoAlta,
            'FechaHoraAlta' => $this->FechaHoraAlta,
            'FechaHoraEgresoAdm' => $this->FechaHoraEgresoAdministrativo,
            'FechaHoraEgreso' => $this->FechaHoraEgreso,
            'FechaHoraIngreso' => $this->FechaHoraIngreso,
            'IdServicioEgreso' => $this->IdServicioEgreso,
            'IdMedicoEgreso' => $this->IdMedicoEgreso,
            'IdCamaEgreso' => $this->IdCamaEgreso,
            'IdPaciente' => $this->IdPaciente,

            'IdTipoReferenciaDestino' => $this->datosAdicionales->IdTipoReferenciaDestino,
            'IdEstablecimientoDestino' => $this->datosAdicionales->IdEstablecimientoDestino,
            'NroReferenciaDestino' => $this->datosAdicionales->NroReferenciaDestino,
            'CodigoEstablecimientoDestino' => $this->datosAdicionales->establecimientoDestino->Codigo,
            'EstablecimientoDestino' => $this->datosAdicionales->establecimientoDestino->Nombre,


            // DATOS ADICIONALES ALTA
            'Pronostico' => $this->datosAdicionalesAlta->Pronostico,
            'RecomendacionesyTratamiento' => $this->datosAdicionalesAlta->RecomendacionesyTratamiento,
            'EnfermedadActual' => $this->datosAdicionalesAlta->EnfermedadActual,
            'NroActaDef' => $this->datosAdicionalesAlta->NroActaDef,

            // RELACIONES
            'ServicioEgreso' => $this->ServicioEgreso->Nombre,
            'DiagnosticosEgreso' => $this->diagnosticosEgreso->map(function($item){
                return [
                    'IdSubclasificacionDx' => $item->IdSubclasificacionDx,
                    'IdOrdenDx' => $item->idordenDx,
                    'IdDiagnostico' => $item->IdDiagnostico,
                    'Codigo' => $item->diagnostico->CodigoCIE10,
                    'Diagnostico' => $item->diagnostico->Descripcion,

                    // 'Orden' => $item->diagnostico->Descripcion,
                    'SubclasificacionDx' => $item->subClasificacionDx->Descripcion,
                    'OrdenDx' => $item->ordenDx->Descripcion,
                ];
            }),

            'Paciente' => $this->paciente
        ];
    }
}
