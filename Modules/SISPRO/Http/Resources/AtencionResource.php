<?php

namespace Modules\SISPRO\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class AtencionResource extends JsonResource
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
            'IdAtencion' => $this->IdAtencion,
            'IdCuenta' => $this->IdCuenta,
            'IdFuaAtencion' => $this->IdFuaAtencion,
            'IdEmpleado' => $this->IdEmpleado,
            'FechaAtencion' => $this->FechaHoraIngreso,
            'IdTipoServicio' => $this->IdTipoServicio,
            'IdServicioIngreso' => $this->IdServicioIngreso,
            'IdServicioEgreso' => $this->IdServicioEgreso,

            //relaciones
            'Servicio' => $this->ServicioIngreso->Nombre,
            'ApellidosNombres' => $this->Paciente->ApellidosNombres,
            'NroDocumento' => $this->Paciente->NroDocumento,
            'NroHistoria' => $this->Paciente->NroHistoria,


            'IdFuaAtencion' => $this->FuaAtencion->IdFuaAtencion,
            'NroFua' => $this->FuaAtencion->NroFua,
            'FuaResumen' => new ResumenResource($this->FuaAtencion->FuaResumen),

            // 'Fua' => [
            //     'IdFuaAtencion' => $this->FuaAtencion->IdFuaAtencion,
            //     'Numero' => $this->FuaAtencion->NroFua,
            //     'FuaResumen' => $this->FuaAtencion->FuaResumen,
            //     'EstadoPaquete' => $this->FuaAtencion->FuaResumen->Paquete->Estado,
            // ],

        ];
    }
}
