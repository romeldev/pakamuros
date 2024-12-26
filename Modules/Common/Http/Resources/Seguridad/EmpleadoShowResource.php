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

            'pais' => $this->pais,
            'IdTipoSexo' => $this->IdTipoSexo,

            'EsMedico' => $this->Medico->IdMedico != null,


            'Medico' => [
                'IdMedico' => $this->Medico->IdMedico,
                'Colegiatura' => $this->Medico->Colegiatura,
                'Rne' => $this->Medico->rne,
                'LoteHis' => $this->Medico->LoteHIS,
                'IdColegioHis' => $this->Medico->idColegioHIS,
                'Egresado' => $this->Medico->egresado,
                'IdEspecialidad' => $this->Medico->IdEspecialidad,
                'Especialidades' => $this->Medico->Especialidades->map(function($item) {
                    return [
                        "IdEspecialidad" => $item->IdEspecialidad,
                        "Descripcion" => $item->Nombre,
                    ];
                }),
            ],

            'Roles' => $this->Roles->map(function($item) {
                return [
                    "IdRol" => $item->IdRol,
                    "Descripcion" => $item->Nombre,
                ];
            }),

            'Cargos' => $this->Cargos->map(function($item) {
                return [
                    "IdCargo" => $item->idTipoCargo,
                    "Descripcion" => $item->Cargo,
                ];
            }),

            'LugaresTrabajo' => $this->LugaresTrabajo->map(function($item) {
                return [
                    "IdArea" => $item->idLaboraArea,
                    "IdSubArea" => $item->idLaboraArea,
                    "Area" => $item->Area->Descripcion,
                    "SubArea" => $item->SubArea->Descripcion,
                ];
            }),
            // AGREGAR CAMPO DEL NIVEL AREA PARA QUE FUNCINE MAS RAPIDO
            'LugaresTrabajoArea' => $this->LugaresTrabajoArea->map(function($item) {
                return [
                    "IdTipoArea" => $item->IdNivelArea,
                    "IdNodo" => $item->IdAreaTrabajo,
                    "Area" => $item->nivelTrabajoArea ? $item->nivelTrabajoArea->Descripcion : null,  // Acceder al nombre del Nivel Area
                    "SubArea" => $item->lugarTrabajoArea ? $item->lugarTrabajoArea->Nombre : null,  // Acceder al nombre de la SubArea
                ];
            }),
        ];
    }
}
