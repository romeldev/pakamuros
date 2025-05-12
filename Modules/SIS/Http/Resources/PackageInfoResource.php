<?php

namespace Modules\SIS\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class PackageInfoResource extends JsonResource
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
            'Resumen' => [
                'IdPaquete' => $this->IdPaquete,
                'Nombre' => $this->Nombre,
                'Digitador' => $this->Digitador->ApellidosNombres,
                'Atenciones' => $this->Resumen->CantATE
            ],
            'Seguimiento' => $this->PackageProcess,
            'Fuas' => $this->getFuas(),
        ];
    }

    private function getFuas()
    {
        return $this->Fuas->map(function ($fua) {
            return [
                'IdFua' => $fua->IdFua,
                'Numero' => $fua->Lote.'-'.$fua->Correlativo,
                'Paciente' => $fua->ApellidosNombres,
                'CodigoPrestacion' => $fua->CodigoPrestacion,
                'Cuenta' => $fua->Atencion->IdCuenta,
                'FechaAtencion' => $fua->FechaAtencion,
            ];
        });
    }
}
