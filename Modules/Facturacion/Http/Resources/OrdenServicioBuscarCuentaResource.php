<?php

namespace Modules\Facturacion\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\DB;

class OrdenServicioBuscarCuentaResource extends JsonResource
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
            'IdPaciente' => $this->IdPaciente,
            'IdTipoFinanciamiento' => $this->IdTipoFinanciamiento,
            'IdFuenteFinanciamiento' => $this->idFuenteFinanciamiento,
            'IdServicioActual' => $this->IdServicioIngreso, // solo para consulta externa
            'Estado' => $this->Estado->Descripcion,
            'FechaIngreso' => $this->FechaIngreso,

            'TipoServicio' => $this->TipoServicio->Descripcion,

            'Diagnosticos' => $this->AtencionDiagnosticos->map(function($item) {
                return [
                    'IdDiagnostico' => $item->IdDiagnostico,
                    'Descripcion' => $item->Diagnostico->Descripcion,
                    'Codigo' => $item->Diagnostico->Codigo,
                ];
            }),


            'Paciente' => [
                'IdPaciente' => $this->Paciente->IdPaciente,
                'ApellidosNombres' => $this->Paciente->ApellidosNombres,
                'NroHistoria' => $this->Paciente->NroHistoria,
            ],

            'Servicios' => $this->getServiciosQueSonPuntosCarga(),
        ];
    }

    public function getServiciosQueSonPuntosCarga()
    {
        $data = DB::connection('sigh')->select("exec DevuelveServiciosQueSonPuntosCarga '($this->IdTipoServicio) and  dbo.Servicios.idEstado=1 ORDER BY dbo.TiposServicio.Descripcion,dbo.Servicios.Nombre'");
        return collect($data)->map(function($item) {
            return [
                'IdServicio' => (int) $item->IdServicio,
                'IdPuntoCarga' => (int) $item->IdPuntoCarga,
                'DservicioHosp' => $item->DservicioHosp,
            ];
        });
    }
}
