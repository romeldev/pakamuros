<?php

namespace Modules\BancoSangre\Http\Resources\Seleccion;

use Carbon\Carbon;
use Illuminate\Http\Resources\Json\JsonResource;

class PostulanteRENIECResource extends JsonResource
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
            'NoAptoPerm'                => null,
            'LugarTrabajo'              => null,
            'Email'                     => null,
            'ApellidoPaterno'           => $this->ApellidoPaterno,
            'ApellidoMaterno'           => $this->ApellidoMaterno,
            'Nombres'                   => $this->Nombres,
            'FechaNacimiento'           => $this->FechaNacimiento,
            'NroDocumento'              => $this->NroDocumento,
            'Telefono'                  => null,
            'IdTipoSexo'                => $this->IdTipoSexo,
            'IdEstadoCivil'             => null,
            'IdDocIdentidad'            => $this->IdDocIdentidad,
            'IdTipoOcupacion'           => null,
            'IdPaisDomicilio'           => $this->IdPaisDomicilio ?? 166,
            'IdDepartamentoDomicilio'   => $this->IdDepartamentoDomicilio,
            'IdProvinciaDomicilio'      => $this->IdProvinciaDomicilio,
            'IdDistritoDomicilio'       => $this->IdDistritoDomicilio,
            'IdCentroPobladoDomicilio'  => $this->IdCentroPoblado,
            'DireccionDomicilio'        => $this->DireccionDomicilio,
            'IdEtnia'                   => null,
            'Edad'                      => Carbon::parse($this->FechaNacimiento)->age,
            'Viajes'                    => [],
            'Historico'                 => [],
            'Info'                      => [
                'DiasHabilitacion'       => $this->IdTipoSexo == 1 ? 90 : 120,
                'FechaUltimaDonacion'   => null,
                'FechaHabilitacion'     => null,
                'NoAptoPerm'            => false,
            ]
        ];
    }
}
