<?php

namespace Modules\Hospitalizacion\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;
use Modules\CentroQuirurgico\Http\Resources\FirmaResource;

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
        // dd($this->fecha_hospitalizacion);
        return [
            'id'                    => $this->id,
            'EspecialistaId'        => $this->especialista_id,
            'Especialista'          => $this->especialista->FullName,
            'PacienteId'            => $this->paciente_id,
            'Paciente'              => $paciente->FullName,
            'ApellidosNombres'      => $paciente->FullName,
            'TipoIdentidad'         => needle($paciente->TipoDocIdentidad)->Descripcion,
            'NroDocumento'          => needle($paciente)->NroDocumento ?? 'S/N',
            'DireccionDomicilio'    => $paciente->DireccionDomicilio,
            'ServicioId'            => $this->servicio_id,
            'Servicio'              => $this->servicio->Nombre,
            'AtencionId'            => $this->atencion_id,
            'IdCuenta'              => $this->atencion->IdCuentaAtencion,
            'ServDestId'            => $this->serv_dest_id,
            'ServDest'              => optional($this->servicio_destino)->Nombre,
            'FechaHospitalizacion'  => dateFormat($this->fecha_hospitalizacion, 'Y-m-d'),
            'HoraHospitalizacion'   => dateFormat($this->hora_hospitalizacion, 'H:i:s'),
            'HospDate'             => implode(' ', [
                dateFormat($this->fecha_hospitalizacion, 'Y-m-d'),
                dateFormat($this->hora_hospitalizacion, 'H:i:s')
            ]),
            'FechaEstimadaQx'       => dateFormat($this->fecha_estimada_qx, 'Y-m-d'),
            'Apoderado'             => $this->apoderado,
            'TelefonoApoderado'     => $this->telefono_apoderado,
            'CamaId'                => $this->cama_id,
            'Edad'                  => $this->edad,
            'TipoEdadId'            => $this->tipo_edad_id,
            'EdadText'              => $this->edad_text,
            'Observacion'           => $this->observacion,
            'Diagnosticos'          => $this->diagnosticosPivot->map(function ($item) {
                return (object)[
                    'IdDiagnostico' => $item->diagnostico_id,
                    'CodigoCIE10'   => trim($item->diagnostico->CodigoCIE10),
                    'Descripcion'   => $item->diagnostico->Descripcion,
                ];
            }),
            'SolSalaOpeCount'       => $this->solicitudes_sala_operacion_count,
            'CreatedAt'             => dateFormat($this->created_at, 'Y-m-d H:i:s'),
            'UpdatedAt'             => $this->updated_at,

            'FuenteFinanciamiento'  => optional($this->atencion->fuenteFinanciamiento_sgh)->Descripcion,
            'Sexo'                  => $paciente->tipoSexo->Descripcion,
            'Firma'                 => FirmaResource::make($this->firma),
            'IdUsuario'             => $this->especialista_id,
        ];
    }
}
