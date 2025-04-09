<?php

namespace Modules\Common\Http\Resources\Seguridad;

use Illuminate\Http\Resources\Json\JsonResource;

class EmpleadoShowResource extends JsonResource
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
            'ApellidoPaterno' => $this->ApellidoPaterno,
            'ApellidoMaterno' => $this->ApellidoMaterno,
            'Nombres' => $this->Nombres,
            'Dni' => $this->DNI,
            'CodigoPlanilla' => $this->CodigoPlanilla,
            'NroDocumento' => $this->NroDocumento,
            'IdTipoDocumento' => $this->idTipoDocumento,
            'IdTipoEmpleado' => $this->IdTipoEmpleado,
            // 'IdCondicionTrabajo' => $this->IdCondicionTrabajo,
            'IdCondicionTrabajo' => $this->CondicionEmpleado->Estado == true
                                  ? $this->IdCondicionTrabajo : null, // O '' si prefieres un valor vacío
            'IdTipoDestacado' => $this->idTipoDestacado,
            'EsActivo' => $this->esActivo,
            'IdRegimenLaboral' => $this->tipoRegimen->IdRegimenLaboral ?? null,
            'RegimenLaboral' => $this->tipoRegimen->Descripcion ?? null,

            'FechaNacimiento' => $this->FechaNacimiento,
            'Correo' => $this->correo=='0' ? null : $this->correo,
            'Telefono' => $this->telefono=='0'? null : $this->telefono,
            'Usuario' => $this->Usuario,
            'Password' => null,

            //relaciones
            'TipoDocumento' => $this->TipoDocumento->Descripcion,
            'CondicionTrabajo' => $this->CondicionEmpleado->Descripcion,
            'Imagen' => $this->Imagen,
            'Firma' => $this->Firma,

            'IdTipoSexo' => $this->IdTipoSexo,
            'pais' => $this->pais,

            'EsMedico' => $this->Medico->IdMedico != null,


            'Medico' => [
                'IdMedico' => $this->Medico->IdMedico,
                'Colegiatura' => $this->Medico->Colegiatura,
                'Rne' => $this->Medico->rne,
                'LoteHis' => $this->Medico->LoteHIS,
                'IdColegioHis' => $this->Medico->idColegioHIS,
                'Egresado' => $this->Medico->egresado,
                'IdEspecialidad' => $this->Medico->IdEspecialidad,
                'Especialidades' => $this->Medico->Especialidades->sortBy('Nombre') // Ordena por el campo 'Nombre' (A-Z)
                ->values()->map(function($item) {
                    return [
                        "IdEspecialidad" => $item->IdEspecialidad,
                        "Descripcion" => $item->Nombre,
                        "Departamento" => $item->departamento->Nombre ?? null,
                    ];
                }),
            ],

            'Roles' => $this->Roles->sortBy(function($item) {
                return strtolower($item->Nombre); // Ordena case-insensitive
            })
            ->values()->map(function($item) {
                return [
                    "IdRol" => $item->IdRol,
                    "Descripcion" => $item->Nombre,
                ];
            }),

            'Cargos' => $this->Cargos->sortBy(function($item) {
                return strtolower($item->Cargo); // Ordena case-insensitive
            })
            ->values()->map(function($item) {
                return [
                    "IdCargo" => $item->idTipoCargo,
                    "Descripcion" => $item->Cargo,
                ];
            }),

            'LugaresTrabajo' => $this->LugaresTrabajo->sortBy(function ($item) {
                // Ordena primero por Area->Descripcion y luego por SubArea->Descripcion
                return [
                    strtolower($item->Area->Descripcion ?? ''), // Ignora mayúsculas/minúsculas
                    strtolower($item->SubArea->Descripcion ?? ''), // Segundo criterio
                ];
            })
            ->values()->map(function($item) {
                return [
                    "IdArea" => $item->idLaboraArea,
                    "IdSubArea" => $item->idLaboraArea,
                    "Area" => $item->Area->Descripcion,
                    "SubArea" => $item->SubArea->Descripcion,
                ];
            }),
        ];
    }
}
