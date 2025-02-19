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

            //relaciones
            'TipoDocumento' => $this->TipoDocumento->Descripcion,
            'CondicionTrabajo' => $this->CondicionEmpleado->Estado === true
                                ? $this->CondicionEmpleado->Descripcion : null,
            'TipoEmpleado' => $this->TipoEmpleado->Descripcion,
            'IdRegimenLaboral' => $this->tipoRegimen->IdRegimenLaboral ?? null,
            'RegimenLaboral' => $this->tipoRegimen->Descripcion ?? null,
        ];
    }
}
