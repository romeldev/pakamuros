<?php

namespace Modules\Susalud\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class AcreditacionResource extends JsonResource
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
            'id'  => $this->ID,
            'fechaAtencion'  => $this->FECHA_ATENCION,
            'idTipoDocumento'  => $this->ID_TIPO_DOCUMENTO,
            'nroDocumento'  => $this->NRO_DOCUMENTO,
            'apellidoPaterno'  => $this->APELLIDO_PATERNO,
            'apellidoMaterno'  => $this->APELLIDO_MATERNO,
            'nombre'  => $this->NOMBRES,
            'coAseguradora'  => $this->CO_ASEGURADORA,

            'fechaAutorizacion'  => $this->FECHA_AUTORIZACION,
            'nroAutorizacion'  => $this->NRO_AUTORIZACION,
            'coAfiliacion'  => $this->CO_AFILIACION,
            'idPaciente'  => $this->ID_PACIENTE,
            'idTransaction'  => $this->ID_TRANSACCION,
            'fullname'  => $this->APELLIDOS_NOMBRES,
            'noAseguradora'  => $this->Aseguradora->NO_SHORTNAME,

            'tipo'  => $this->TIPO,
            'estado'  => $this->ESTADO,
            'estadoMensaje'  => $this->ESTADO_MENSAJE,
            'noTiDocumento'  => $this->TipoDocumento->DE_NOMCORTO,
            'prioridad'  => $this->PRIORIDAD,
        ];
    }
}
