<?php

namespace Modules\SISPRO\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class FuaResource extends JsonResource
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
            'IdFua' => $this->IdFua,
            'FechaAtencion' => $this->FechaAtencion,
            'Periodo' => $this->Periodo,
            'Mes' => $this->Mes,
            'FuaDisa' => $this->FuaDisa,
            'Lote' => $this->Lote,
            'Correlativo' => $this->Correlativo,
            'IpressRenaes' => $this->IpressRenaes,
            'Asegurado' => $this->ApellidosNombres,
            'Digitador' => $this->Digitador,
            'FechaRegistro' => $this->FechaRegistro,
            'Estado' => $this->Estado,
            // Relaciones
            'Digitador' => $this->Digitador->ApellidosNombres,
            'CodigoPrestacion' => $this->CodigoPrestacion,
            'Servicio' => $this->Servicio->Descripcion,

            'Cuentas' => $this->Atenciones->pluck('IdCuenta'),

            'IdAtencion' => $this->IdAtencion,
            'Responsable' => $this->FuaResponsable->Empleado->ApellidosNombres,
            'NroFormato' => $this->NroFormato,
            'EstadoEnvio' => $this->EstadoEnvio,
            'IdPaqueteActual' => $this->IdPaqueteActual,

            'IdAuditor' => $this->IdAuditor,
            'Auditor' => $this->Auditor->UserAbrev,
        ];
    }
}
