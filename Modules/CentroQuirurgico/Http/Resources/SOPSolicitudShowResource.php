<?php

namespace Modules\CentroQuirurgico\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class SOPSolicitudShowResource extends JsonResource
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
              //  'Codigo'        => $item->Codigo,
                'CodigoCIE10'   => trim($item->CodigoCIE10),
                'Descripcion'   => $item->Descripcion
            ];
        };
        return [
            'id'                    => $this->id,
            'UsuarioId'             => $this->usuario_id,
            'EspecialistaId'        => $this->especialista_id,
            'PacienteId'            => $this->paciente_id,
            'ServicioId'            => $this->servicio_id,
            'AtencionId'            => $this->atencion_id,
            'SolicitudHospId'       => $this->solicitud_hosp_id,
            'TipoEdadId'            => $this->tipo_edad_id,
            'Edad'                  => $this->edad,
            'IdSiaSis'              => $this->IdSiaSis,
            'EsEmergencia'          => $this->es_emergencia,
            'TiempoOperatorio'      => $this->tiempo_operatorio,
            'FechaEstimadaQx'       => $this->fecha_estimada_qx->format('Y-m-d'),
            'FechaEstimadaQxFmt'    => $this->fecha_estimada_qx->format('d-m-Y'),
            'Hemoglobina'           => $this->hemoglobina,
            'GrupoSanguineo'        => $this->grupo_sanguineo,
            'FactorRH'              => $this->factor_rh,
            'Observacion'           => $this->observacion,
            'ConsecuenciasNoTrat'   => $this->consecuencias_no_trat,
            'EstadoId'              => $this->estado_id,
            'AsistentesIds'         => $this->asistentes->pluck('IdEmpleado'),
            'Diagnosticos'          => $this->diagnosticos->map($callDiag),
            'Comorbilidades'        => $this->comorbilidades->map($callDiag),
            'Intervenciones'        => $this->intervencionesPivot->map(function ($item) {
                return (object)[
                    'IdProducto'    => $item->producto_id,
                    'Codigo'        => $item->producto->Codigo,
                    'CodigoCIE10'   => $item->CodigoCIE10,
                    'tipo'          => $item->tipo,
                    'Descripcion'   => $item->producto->Nombre,
                    'Nombre'        => $item->producto->Nombre,
                ];
            }),
            'TratamientosAlt'        => $this->tratamientos_alt->map(function ($item) {
                return (object)[
                    'IdProducto'    => $item->IdProducto,
                    'Codigo'        => $item->Codigo,
                    'CodigoCIE10'   => $item->pivot->CodigoCIE10,
                    'tipo'          => $item->pivot->tipo,
                    'Descripcion'   => $item->Nombre,
                    'Nombre'   => $item->Nombre,
                   
                ];
            }),
            'ComplicacionesIds'    => $this->complicacionesMany->pluck('id'),
            'ConsecuenciasIds'     => $this->consecuenciasNotratamiento->pluck('id'),
            //ADITIONALS
            'IdCuentaAtencion'      => $this->atencion->IdCuentaAtencion,
            'IdCuenta'              => $this->atencion->IdCuentaAtencion,
            'NroHistoriaClinica'    => $paciente->NroHistoriaClinica,
            'IdTipoFinanciamiento'  => $this->atencion->IdTipoFinanciamiento,
            'FuenteFinanciamiento'  => $this->atencion->fuenteFinanciamiento_sgh->Descripcion ?? null,
            'TipoSIS'               => optional($this->atencion->DatosAdicionales->SeguroSis)->descTipoSeguro,
            'SIS'                   => optional($this->atencion->DatosAdicionales->SeguroSis)->SisText,
            'TipoDocumento'         => $this->Paciente->DocIdentidad->Descripcion,
            'NroDocumento'          => $this->Paciente->NroDocumento ?? 'S/N',
            'ApellidosNombres'      => $this->Paciente->ApellidosNombres,
            'Sexo'                  => $this->Paciente->TipoSexo->Descripcion ?? null,
            'EdadText'              => $this->EdadText,
            'Especialista'          => $this->especialista->FullName,
            'Servicio'              => $this->servicio->Nombre,
            'AsistentesText'       => $this->asistentes->map(function ($item) {
                return $item->FullName;
            })->implode(', '),
            'Usuario'               => $this->usuario->FullName,
            'TipoCirugia'           => $this->TipoCirugia,
            'FechaEstimadaQ'        => $this->fecha_estimada_qx->format('d/m/Y'),
            'IdUsuario'             => $this->usuario_id,

          


            // /** BEGIN PACIENTE**/
            // 'paciente_text'         => $paciente->FullName,
            // 'tipoDocIdentidad'      => needle($paciente->TipoDocIdentidad)->Descripcion,
            // 'NroDocumento'          => needle($paciente)->NroDocumento ?? 'S/N',
            // 'seguroSis'             => new CBasicSisFiliacionAltResource($this->sisFiliacion),
            // /** END PACIENTE**/
            // 'usuario_text'          => $this->usuario->FullName,
            // 'created_at'            => dateFormat($this->created_at, 'Y-m-d H:i:s'),
            // 'updated_at'            => $this->updated_at,
        ];
    }
}
