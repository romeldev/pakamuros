<?php

namespace Modules\BancoSangre\Http\Resources\Seleccion;

use Illuminate\Http\Resources\Json\JsonResource;

class PostulanteShowResource extends JsonResource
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
            'id'                        => $this->id ?? null,
            'NoAptoPerm'                => $this->no_apto_perm ?? null,
            'LugarTrabajo'              => $this->lugar_trabajo ?? null,
            'Email'                     => $this->Email ?? null,
            'ApellidoPaterno'           => $this->ApellidoPaterno,
            'ApellidoMaterno'           => $this->ApellidoMaterno,
            'Nombres'                   => $this->Nombres,
            'FechaNacimiento'           => $this->FechaNacimiento,
            'NroDocumento'              => $this->NroDocumento,
            'Telefono'                  => $this->Telefono ?? null,
            'IdTipoSexo'                => $this->IdTipoSexo,
            'IdEstadoCivil'             => $this->IdEstadoCivil ?? null,
            'IdDocIdentidad'            => $this->IdDocIdentidad,
            'IdTipoOcupacion'           => $this->IdTipoOcupacion,
            'IdPaisDomicilio'           => $this->IdPaisDomicilio,
            'IdDepartamentoDomicilio'   => $this->IdDepartamentoDomicilio,
            'IdProvinciaDomicilio'      => $this->IdProvinciaDomicilio,
            'IdDistritoDomicilio'       => $this->IdDistritoDomicilio,
            'IdCentroPobladoDomicilio'  => $this->IdCentroPobladoDomicilio,
            'DireccionDomicilio'        => $this->DireccionDomicilio,
            'IdEtnia'                   => $this->IdEtnia,
            'Edad'                      => $this->Edad,
            'Viajes'                    => ViajeShowResource::collection($this->Viajes),
        ];
    }
}
