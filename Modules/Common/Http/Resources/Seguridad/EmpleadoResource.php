<?php

namespace Modules\Common\Http\Resources\Seguridad;

use Illuminate\Http\Resources\Json\JsonResource;

class EmpleadoResource extends JsonResource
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
            'IdEmpleado' => $this->IdEmpleado,
            'ApellidosNombres' => $this->ApellidosNombres,
            'CodigoPlanilla' => $this->CodigoPlanilla,
            'Dni' => $this->DNI,
            'NroDocumento' => $this->NroDocumento,
            'IdTipoDocumento' => $this->idTipoDocumento,
            'IdTipoEmpleado' => $this->IdTipoEmpleado,
            // 'IdCondicionTrabajo' => $this->IdCondicionTrabajo,
            'IdCondicionTrabajo' => $this->CondicionEmpleado->Estado === true
                                  ? $this->IdCondicionTrabajo : null, // O '' si prefieres un valor vacío
            'Activo' => $this->esActivo,
            'pais' => $this->pais,
            'IdAreaTrabajo' => $this->IdAreaTrabajo,
            'NombreAreaTrabajo' => $this->organigrama->Nombre ?? null,

            //relaciones
            'TipoDocumento' => $this->TipoDocumento->Descripcion,
            'CondicionTrabajo' => $this->CondicionEmpleado->Estado === true
                                ? $this->CondicionEmpleado->Descripcion : null,
            'TipoEmpleado' => $this->TipoEmpleado->Descripcion,

            // Lugares de trabajo asociados
            'LugaresTrabajo' => $this->LugaresTrabajoArea->map(function ($lugar) {
                return [
                    'IdTipoArea' => $lugar->IdNivelArea,
                    'TipoArea' => $lugar->nivelTrabajoArea ? $lugar->nivelTrabajoArea->Descripcion : null,
                    'IdNodo' => $lugar->IdAreaTrabajo,
                    'NombreArea' => $lugar->lugarTrabajoArea ? $lugar->lugarTrabajoArea->Nombre : null,
                ];
            })->sortBy('TipoArea')->toArray(),
        ];
    }
}
