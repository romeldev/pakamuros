<?php

namespace Modules\Auth\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class AuthResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request
     * @return array
     */
    public function toArray($request)
    {
        return [
            'IdEmpleado' => $this->IdEmpleado,
            'Usuario' => $this->Usuario,
            'Nombres' => $this->Nombres,
            'ApellidoPaterno' => $this->ApellidoPaterno,
            'ApellidoMaterno' => $this->ApellidoMaterno,
            'Correo' => $this->correo,
            'IdTipoDocumento' => $this->idTipoDocumento,
            'TipoDocumento' => $this->TipoDocumento->Descripcion,
            'NroDocumento' => $this->NroDocumento,
            'IdTipoSexo' => $this->IdTipoSexo,
            'Fullname' => $this->Fullname,
            'EsAsistencial' => !!$this->Medico->IdMedico,
            'IdMedico' => $this->Medico->IdMedico,
            'TieneImagen' => $this->Imagen ? true : false,

            // 'Roles' => $this->getUserRoles(),
            // 'Permisos' => $this->getUserPermisos(),
            'Reportes' => $this->getUserReports(),
            // 'Acciones' => $this->getUserMenus(),
        ];
    }

    public function getUserRoles()
    {
        return UserRolResource::collection($this->Roles2);
    }

    public function getUserPermisos()
    {
        $permisos = $this->Roles2->flatMap->Permisos;
        $permisos = $permisos->unique('IdPermiso')->sortBy('IdPermiso');
        return UserPermisoResource::collection($permisos);
    }

    public function getUserReports()
    {
        $reportes = $this->Roles2->flatMap->Reportes;
        $reportes = $reportes->unique('idReporte')->sortBy('idReporte');
        return UserReportResource::collection($reportes);
    }

    public function getUserMenus()
    {
        $menus = $this->Roles2->flatMap->BarItems;
        $menus = $menus->unique('IdListItem')->sortBy('Grupo.Clave');
        return UserMenuResource::collection($menus);
    }
}
