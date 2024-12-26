<?php

namespace Modules\CentroQuirurgico\Http\Resources;

use App\Http\Resources\CBasicSisFiliacionAltResource;
use Illuminate\Http\Resources\Json\JsonResource;

class SOPSolicitudResource extends JsonResource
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
        $callDiag = function ($item) {
            return (object)[
                'IdDiagnostico' => $item->IdDiagnostico,
                'CodigoCIE10'   => trim($item->CodigoCIE10),
                'Descripcion'   => $item->Descripcion
            ];
        };
        return [
            'id'                    => $this->id,
            'atencion_id'           => $this->atencion_id,
            'IdCuentaAtencion'      => optional($this->atencion)->IdCuentaAtencion,
            /** BEGIN PACIENTE**/
            'paciente_id'           => $this->paciente_id,
            'paciente_text'         => $paciente->FullName,
            'NroHistoriaClinica'    => $paciente->NroHistoriaClinica,
            'tipoDocIdentidad'      => needle($paciente->TipoDocIdentidad)->Descripcion,
            'NroDocumento'          => needle($paciente)->NroDocumento ?? 'S/N',
            'seguroSis'             => new CBasicSisFiliacionAltResource($this->sisFiliacion),
            /** END PACIENTE**/
            'especialista_id'       => $this->especialista_id,
            'especialista_text'     => $this->especialista->FullName,
            'asistentes_ids'        => $this->asistentes->pluck('IdEmpleado'),
            'asistentes_text'       => $this->asistentes->map(function ($item) {
                return $item->FullName;
            })->implode(', '),
            // 'asistente_text'        => $this->asistente->FullName,
            'servicio_id'           => $this->servicio_id,
            'servicio_text'         => $this->servicio->Nombre,
            'tipo_edad_id'          => $this->tipo_edad_id,
            'edad'                  => $this->edad,
            'edad_text'             => $this->edad_text,
            'solicitud_hosp_id'     => $this->solicitud_hosp_id,
            'IdSiaSis'              => $this->IdSiaSis,
            'es_emergencia'         => $this->es_emergencia,
            'tiempo_operatorio'     => $this->tiempo_operatorio,
            'fecha_estimada_qx'     => $this->fecha_estimada_qx->format('Y-m-d'),
            'fecha_estimada_qx_fmt' => $this->fecha_estimada_qx->format('d-m-Y'),
            'hemoglobina'           => $this->hemoglobina,
            'grupo_sanguineo'       => $this->grupo_sanguineo,
            'factor_rh'             => $this->factor_rh,
            'diagnosticos'          => $this->diagnosticos->map($callDiag),
            'comorbilidades'          => $this->comorbilidades->map($callDiag),
            'intervenciones'        => $this->intervencionesPivot->map(function ($item) {
                return (object)[
                    'IdProducto'    => $item->producto_id,
                    'Codigo'        => $item->producto->Codigo,
                    'CodigoCIE10'   => $item->CodigoCIE10,
                    'tipo'          => $item->tipo,
                    'Descripcion'   => $item->producto->Nombre,
                ];
            }),
            'tratamientos_alt'        => $this->tratamientos_alt->map(function ($item) {
                return (object)[
                    'IdProducto'    => $item->IdProducto,
                    'Codigo'        => $item->Codigo,
                    'CodigoCIE10'   => $item->pivot->CodigoCIE10,
                    'tipo'          => $item->pivot->tipo,
                    'Descripcion'   => $item->Nombre,
                ];
            }),
            'usuario_id'            => $this->usuario_id,
            'usuario_text'          => $this->usuario->FullName,
            'complicaciones_ids'    => $this->complicacionesMany->pluck('id'),
            'consecuencias_ids'     => $this->consecuenciasNotratamiento->pluck('id'),
            'observacion'           => $this->observacion,
            'created_at'            => dateFormat($this->created_at, 'Y-m-d H:i:s'),
            'updated_at'            => $this->updated_at,
        ];
    }
}
