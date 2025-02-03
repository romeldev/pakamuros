<?php

namespace Modules\Enfermeria\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class KardexSeguimientoResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
        $soluciones = $this->SolucionAdministraciones->sortByDesc('FechaHoraInicio');
        $medicamentos = $this->MedicamentoAdministraciones->sortByDesc('FechaHoraEjecucion');
        $solicitudes = $this->SolicitudesEjecutadas->sortByDesc('FechaHoraEjecucion');
        $interconsultas = $this->InterconsultasEjecutadas->sortByDesc('FechaHoraEjecucion');
        $intervenciones = $this->IntervencionesEjecutadas->sortByDesc('FechaHoraEjecucion');
        return [
            'IdSeguimiento'                 => $this->IdSeguimiento,
            'IdKardex'                      => $this->IdKardex,
            'IdEmpleado'                    => $this->IdEmpleado,
            'Empleado'                      => $this->Empleado->ApellidosNombres,
            'Dieta'                         => $this->Dieta,
            'FechaApertura'                 => $this->FechaApertura->format('Y-m-d H:i:s'),
            'FechaCierre'                   => optional($this->FechaCierre)->format('Y-m-d H:i:s'),
            'FechaRegistro'                 => $this->FechaRegistro,
            'SolucionAdministraciones'      => KardexSolucionAdministracionResource::collection($soluciones),
            'MedicamentoAdministraciones'   => KardexMedicamentoAdministracionResource::collection($medicamentos),
            'SolicitudesEjecutadas'         => KardexSolicitudEjecutadaResource::collection($solicitudes),
            'InterconsultasEjecutadas'      => KardexInterconsultaEjecutadaResource::collection($interconsultas),
            'IntervencionesEjecutadas'      => KardexIntervencionesEjecutadaResource::collection($intervenciones),
        ];
    }
}
