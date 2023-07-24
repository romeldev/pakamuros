<?php

namespace Modules\ArchivoClinico\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class CitaAsignadaRes extends JsonResource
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
            "id"                        => $this->id,
            "atencion_cuenta_id"        => $this->atencion_cuenta_id,
            "hc"                        => $this->hc,
            "digito_hc"                 => $this->digito_hc,
            "servicio_id"               => $this->servicio_id,
            "servicio"                  => $this->servicio->Nombre,
            "paciente_id"               => $this->paciente_id,
            "ubicacion"                 => $this->ubicacion,
            "paciente"                  => optional($this->paciente)->FullName,
            "empleado_id"               => $this->empleado_id,
            "empleado"                  => optional($this->empleado)->FullName,
            "estado_busqueda_id"        => $this->estado_busqueda_id,
            "estado_busqueda"           => $this->estadoBusqueda->nombre,
            "estado_color"              => $this->estadoBusqueda->color,
            "motivo_hc_no_ubicada_id"   => $this->motivo_hc_no_ubicada_id,
            "motivoHcNoUbicada"         => optional($this->motivoHcNoUbicada)->descripcion,
            "fecha_cita"                => dateFormat($this->fecha_cita->format('d-m-Y').' '.$this->hora_cita, 'd-m-Y H:i'),
            "fecha_cita_db"             => $this->fecha_cita->format('Y-m-d'),
            "hora_cita"                 => substr($this->hora_cita, 0, 8),
            "updated_at"                => $this->updated_at->format('Y-m-d H:i:s'),
        ];
    }
}
