<?php

namespace Modules\Emergencia\Http\Resources;

use App\SIGH\Models\Common\AtencionDiagnostico;
use App\SIGH\Models\Common\Paciente;
use App\SIGH\Models\Maestra\ClasificacionDx;
use App\SIGH\Models\Maestra\SubClasificacionDx;
use Illuminate\Http\Resources\Json\JsonResource;
use Modules\Emergencia\Models\Triaje;

class TriajeAdmisionResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
        $paciente = $this->getPaciente();

        return [
            'IdTriaje' => $this->IdTriaje,
            'IdIngreso' => $this->IdIngreso,
            'IdEmpleado' => $this->IdUsuario,
            'TipoAtencion' => $this->TipoAtencion,
            'IdServicio' => $this->IdServicio,
            'IdCama' => $this->IdCama,
            'IdTipoGravedad' => $this->IdTipoGravedad,
            'IdCausaExternaMorbilidad' => $this->IdCausaExternaMorbilidad,
            'MotivoConsulta' => $this->MotivoConsulta,

            'IdEspecialidad' => $this->servicio->IdEspecialidad,
            'EsObservacionEmergencia' => $this->servicio->EsObservacionEmergencia,
            'IdMedico' => $this->getIdMedico(),

            //Ingreso
            'IdOrigenAtencion' => $this->ingreso->IdOrigenAtencion,
            'FechaHoraIngreso' => $this->ingreso->FechaCreacion,
            'AcompanianteNombre' => $this->ingreso->AcompanianteNombre,

            'IdSiaSis' => $this->ingreso->IdSiaSis,
            'IdDocIdentidad' => $this->ingreso->IdDocIdentidad,
            'NroDocumento' => $this->ingreso->NroDocumento,
            'ApellidoPaterno' => $this->ingreso->ApellidoPaterno,
            'ApellidoMaterno' => $this->ingreso->ApellidoMaterno,
            'Nombres' => $this->ingreso->Nombres,
            'IdTipoEdad' => $this->ingreso->IdTipoEdad,
            'Edad' => $this->ingreso->Edad,
            'IdTipoSexo' => $this->ingreso->IdTipoSexo,
            'FechaNacimiento' => $this->ingreso->FechaNacimiento,
            'Telefono' => $this->ingreso->Telefono,
            'AcompanianteParentesco' => $this->ingreso->AcompanianteParentesco,
            'AcompanianteNombre' => $this->ingreso->AcompanianteNombre,

            'Paciente' => $paciente? new PacienteResource($paciente): null,

            'Diagnosticos' =>  AdmisionDiagnosticoRequest::collection($this->getDiagnosticos()),
        ];
    }

    public function getDiagnosticos()
    {
        $diagnosticos = $this->triajeDiagnosticos->map(function($dx){
            // $codigo = $dx->SubClasificacionDx->Codigo;
            // $subClasificacion = SubClasificacionDx::where('Codigo', $codigo)->where('IdClasificacionDx', ClasificacionDx::INGRESO_EMER_HOSP)->first();
            $model = new AtencionDiagnostico();
            $model->IdClasificacionDx = ClasificacionDx::INGRESO_EMER_HOSP;
            $model->IdDiagnostico = $dx->IdDiagnostico;
            $model->IdTipo = $dx->IdSubclasificacionDx;
            $model->IdOrden = $dx->IdOrdenDx;
            return $model;
        });

        return $diagnosticos;
    }

    public function getPaciente()
    {
        $paciente = Paciente::where('IdDocIdentidad', $this->ingreso->IdDocIdentidad)
            ->where('NroDocumento', $this->ingreso->NroDocumento)
            ->first();

        return $paciente;
    }

    public function getIdMedico()
    {
        if( $this->TipoAtencion == Triaje::TA_CONSULTA_RAPIDA){
            // $empleado = Empleado::find(1782);
            $empleado = $this->usuario;
            return $empleado->medico? $empleado->medico->IdMedico: null;
        } else {
            return null;
        }
    }
}
