<?php

namespace Modules\ConsultaExterna\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class TriajeAtencionResource extends JsonResource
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
            'IdTipoEdad' => $this->IdTipoEdad,
            'Edad' => $this->Edad,
            'EdadText' => $this->EdadText,
            'ServicioIngreso' => $this->servicioIngreso->Nombre,
            'TipoFinanciamiento' => $this->tipoFinanciamiento->Descripcion,
<<<<<<< HEAD
=======
            'TipoServicio' => $this->TipoServicio->Descripcion,
            'FechaIngreso' => $this->FechaIngreso,

            'IdEstadoCuenta' => $this->cuenta->IdEstado,
            'EstadoCuenta' => $this->cuenta->estado->Descripcion,
            'EdadText' => $this->EdadText,
>>>>>>> d87789dd13b8195098de718508e9f660f37495cf
        ];
    }
}
