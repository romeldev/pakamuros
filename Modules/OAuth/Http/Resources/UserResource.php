<?php

namespace Modules\OAuth\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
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
            'id' => $this->IdEmpleado,
            'username' => $this->username,
            'email' => $this->email,
            'phone' => $this->phone,
            'doc_id' => $this->doc_id,
            'doc_number' => $this->doc_number,
            'firstname' => $this->firstname,
            'lastname' => $this->lastname,
            'initials' => $this->initials,

            'roles' => $this->getUserRoles(),
            'reports' => $this->getUserReports(),
            'permissions' => $this->getUserPermisions(),
        ];
    }

    public function getUserRoles()
    {
        return UserRoleResource::collection($this->Roles2);
    }

    public function getUserReports()
    {
        $reportes = $this->Roles2->flatMap->Reportes;
        $reportes = $reportes->unique('idReporte')->sortBy('idReporte');
        return UserReportResource::collection($reportes);
    }

    public function getUserPermisions()
    {
        $menus = $this->Roles2->flatMap->BarItems;
        $menus = $menus->unique('IdListItem')->sortBy('Grupo.Clave');
        return UserPermissionResource::collection($menus);
    }
}
