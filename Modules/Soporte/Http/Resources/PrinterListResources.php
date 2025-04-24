<?php

namespace Modules\Soporte\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class PrinterListResources extends JsonResource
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
            'Nombre' => $this->Nombre,
            'Ancho' => $this->Ancho,
            'Conexion' => $this->Conexion,
            'IdImpresora' => $this->IdImpresora,
            'Puntos' => $this->Puntos,
            'TipoConexion' => $this->TipoConexion,
            'UsuarioActualizoId' => $this->UsuarioActualizoId,
            'UsuarioRegistroId' => $this->UsuarioRegistroId,
            'UsuarioRegistro' => optional($this->registro)->ApellidosNombres,
            'UsuarioActualizo' => optional($this->actualizo)->ApellidosNombres,
            'driver' => $this->driver,
            'online' => $this->online,
            'online_status' => $this->online_status,
            'port' => $this->port,
            'shared' => $this->shared,
        ];
    }
}
