<?php

namespace Modules\Emergencia\Http\Resources;

use App\SIGH\Models\Common\Empleado;
use App\SIGH\Models\Common\Medico;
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
        ];
    }

    private function getIdMedico()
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
