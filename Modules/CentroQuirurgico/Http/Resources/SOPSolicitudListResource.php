<?php

namespace Modules\CentroQuirurgico\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class SOPSolicitudListResource extends JsonResource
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
            'atencion_id'           => $this->atencion_id,
            'IdCuentaAtencion'      => optional($this->atencion)->IdCuentaAtencion,
            /** BEGIN PACIENTE**/
            'paciente_id'           => $this->paciente_id,
            'paciente_text'         => $paciente->FullName,
            'NroHistoriaClinica'    => $paciente->NroHistoriaClinica,
            'es_emergencia'         => $this->es_emergencia,
            'estado_id'             => $this->estado_id,
            'estado'                => $this->estado,
            'tipoSolicitud'         => $this->es_emergencia === null ? 'CIRUGIA DIA/PROC' : ( $this->es_emergencia ? 'EMERGENCIA' : 'ELECTIVA' ),
            'tipoDocIdentidad'      => needle($paciente->TipoDocIdentidad)->Descripcion,
            'NroDocumento'          => needle($paciente)->NroDocumento ?? 'S/N',
            /** END PACIENTE**/
            'especialista_id'       => $this->especialista_id,
            'especialista_text'     => $this->especialista->FullName,
            'servicio_id'           => $this->servicio_id,
            'servicio_text'         => $this->servicio->Nombre,
            'solicitud_hosp_id'     => $this->solicitud_hosp_id,
            'fecha_estimada_qx'     => $this->fecha_estimada_qx,
            'created_at'            => dateFormat($this->created_at, 'Y-m-d H:i:s'),
            'updated_at'            => $this->updated_at,
            'Firma'                 => FirmaResource::make($this->firma),
            'IdUsuario'             => $this->usuario_id,
        ];
    }
}
