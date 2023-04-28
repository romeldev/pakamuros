<?php

namespace Modules\Hospitalizacion\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class HospSolicResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request
     * @return array
     */
    public function toArray($request)
    {
        $paciente = $this->paciente;
        return [
            'id'                    => $this->id,
            'especialista_id'       => $this->especialista_id,
            'especialista_text'     => $this->especialista->FullName,
            'paciente_id'           => $this->paciente_id,
            'paciente_text'         => $paciente->FullName,
            'tipoDocIdentidad'      => needle($paciente->TipoDocIdentidad)->Descripcion,
            'NroDocumento'          => needle($paciente)->NroDocumento ?? 'S/N',
            'DireccionDomicilio'    => $paciente->DireccionDomicilio,
            'servicio_id'           => $this->servicio_id,
            'servicio_text'         => $this->servicio->Nombre,
            'atencion_id'           => $this->atencion_id,
            'servicio_id'           => $this->servicio_id,
            'servicio_text'         => $this->servicio->Nombre,
            'serv_dest_id'          => $this->serv_dest_id,
            'serv_dest_text'        => optional($this->servicio_destino)->Nombre,
            'fecha_hospitalizacion' => dateFormat($this->fecha_hospitalizacion, 'Y-m-d'),
            'hora_hospitalizacion'  => dateFormat($this->hora_hospitalizacion, 'H:i:s'),
            'hosp_date'             => implode(' ', [
                dateFormat($this->fecha_hospitalizacion, 'Y-m-d'),
                dateFormat($this->hora_hospitalizacion, 'H:i:s')
            ]),
            'fecha_estimada_qx'     => dateFormat($this->fecha_estimada_qx, 'Y-m-d'),
            'apoderado'             => $this->apoderado,
            'telefono_apoderado'    => $this->telefono_apoderado,
            'cama_id'               => $this->cama_id,
            'edad'                  => $this->edad,
            'tipo_edad_id'          => $this->tipo_edad_id,
            'edad_text'             => $this->edad_text,
            'observacion'           => $this->observacion,
            'diagnosticos'          => $this->diagnosticosPivot->map(function ($item) {
                return (object)[
                    'IdDiagnostico' => $item->diagnostico_id,
                    'CodigoCIE10'   => trim($item->diagnostico->CodigoCIE10),
                    'Descripcion'   => $item->diagnostico->Descripcion,
                ];
            }),
            'solSalaOpeCount'       => $this->solicitudes_sala_operacion_count,
            'created_at'            => dateFormat($this->created_at, 'Y-m-d H:i:s'),
            'updated_at'            => $this->updated_at,
        ];
        return parent::toArray($request);
    }
}
