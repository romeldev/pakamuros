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
        $diagnosticos = $this->Diagnosticos->map(function ($item) {
            return [
                'IdDiagnostico' => $item->IdDiagnostico,
                'Codigo' => trim($item->CodigoCIE10),
                'Descripcion' => $item->Descripcion,
            ];
        });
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
           // 'tipoSolicitud'         => $this->es_emergencia === null ? 'CIRUGIA DIA/PROC' : ($this->es_emergencia ? 'EMERGENCIA' : 'ELECTIVA'),
            'tipoSolicitud'         => $this->es_emergencia === null ? 'Cirugía día/proc' : ($this->es_emergencia ? 'Emergencia' : 'Electiva'),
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
            'RecibidoSolicitudSOP' => $this->Programacion->RecibidoSolicitudSOP ?? 0,
            'EstadoProgramacion' => $this->EstadoProgramacion ?? 0,
            'MotivoDenegado' =>  $this->MotivoDenegado,
            'RespuestaCheckList' => RespuestaChecklistResource::make($this->respuestaChecklist) ?? [],
 
            'SolicitudSop'          => [
                'IdSolicitudSop'    => $this->id,
                //  'IdPaciente'        => $paciente->FullName,
                'Paciente'          => $paciente->FullName,
                'ServicioOrigen'    => $this->servicio->Nombre,
                //  'IdCirujano'        => 5,
                'Cirujano'          => $this->especialista->FullName,
                'NumeroHistoria'    => needle($paciente)->NroDocumento ?? 'S/N',
                'NumeroArchivo'     => $paciente->NroHistoriaClinica,
            ],
            'Diagnosticos' => $diagnosticos,
            'Procedimientos'        => $this->intervencionesPivot->map(function ($item) use ($diagnosticos) {
                $dx = $diagnosticos->firstWhere('Codigo', trim($item->CodigoCIE10));
                return (object)[
                    'IdProducto'    => $item->producto_id,
                    'Codigo'        => $item->producto->Codigo,
                    //'Diagnostico'   => $item->CodigoCIE10,
                    'Tipo'          => $item->tipo,
                    'Nombre'   => $item->producto->Nombre,
                    'IdDiagnostico' => $dx ? $dx['IdDiagnostico'] : null,

                ];
            }),
            'Cirujanos' => [
                [
                    'IdEmpleado' => $this->Especialista->IdEmpleado,
                    'ApellidosNombres' => $this->Especialista->FullName,
                ]
            ],
            'Atencion' =>  [
                'IdAtencion' => $this->AtencionMaster->IdAtencion,
                'IdCuenta' => $this->AtencionMaster->IdCuenta,
                'idFuenteFinanciamiento' => $this->AtencionMaster->idFuenteFinanciamiento,
                'Fecha' => $this->AtencionMaster->FechaHoraIngreso,
                'Servicio' => $this->AtencionMaster->ServicioIngreso->Nombre,
                'IdMedico' => $this->AtencionMaster->IdMedico,
                'Medico' => $this->AtencionMaster->MedicoIngreso->Empleado->ApellidosNombres,
                'IdEmpleadoMedico' => $this->AtencionMaster->MedicoIngreso->IdEmpleado,
                
                'IdPaciente' => $this->AtencionMaster->Paciente->IdPaciente,
                'ApellidosNombres' => $this->AtencionMaster->Paciente->ApellidosNombres,
                'NumeroHistoria' => $this->AtencionMaster->Paciente->NumeroHistoria,
                'NumeroArchivo' => $this->AtencionMaster->Paciente->NumeroArchivo,
                'Sexo' => $this->AtencionMaster->Paciente->Sexo->Descripcion,
                'FechaNacimiento' => $this->AtencionMaster->Paciente->FechaNacimiento,
            ],
           
        ];
    }
}
