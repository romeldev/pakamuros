<?php

namespace Modules\Enfermeria\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class KardexResource extends JsonResource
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
            'IdKardex'                  => $this->IdKardex,
            'IdAtencion'                => $this->IdAtencion,
            'IdEmpleado'                => $this->IdEmpleado,
            'IdServicio'                => $this->IdServicio,
            'Secuencia'                 => $this->Secuencia,
            'Piso'                      => $this->Piso,
            'Edad'                      => $this->Edad,
            'IdTipoEdad'                => $this->IdTipoEdad,
            'Peso'                      => $this->Peso,
            'IdFuenteFinanciamiento'    => $this->IdFuenteFinanciamiento,
            'IdTipoFinanciamiento'      => $this->IdTipoFinanciamiento,
            'CodigoAsegurado'           => $this->CodigoAsegurado,
            'DiagnosticosEnf'           => $this->DiagnosticosEnf,
            'IdGradoDependencia'        => $this->IdGradoDependencia,
            'Alergias'                  => $this->Alergias,
            'FechaRegistro'             => $this->FechaRegistro,
            'FechaApertura'             => $this->FechaApertura,
            'FechaCierre'               => optional($this->FechaCierre)->format('Y-m-d H:i:s'),
            'IdServicio'                => $this->Estancia->IdServicio,
            'Servicio'                  => $this->Estancia->Servicio->Nombre,
            'Empleado'                  => $this->Empleado->ApellidosNombres,
            'Cama'                      => $this->Estancia->Cama->Codigo,
        ];
    }
}
