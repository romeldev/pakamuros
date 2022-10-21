<?php

namespace Modules\Emergencia\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class TriajeResource extends JsonResource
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
            'Id' => $this->id,
            'Tipo' => $this->Tipo,
            'Presion' => $this->Presion,
            'Temp' => $this->Temp,
            'Peso' => $this->Peso,
            'Talla' => $this->Talla,
            'Pulso' => $this->Pulso,
            'Sato2' => $this->Sato2,
            'Fc' => $this->Fc,
            'Fr' => $this->Fr,

            // DATOS ATENCION
            'IdTipoServicio' => $this->IdTipoServicio,
            'IdServicio' => $this->IdServicio,
            'IdServicioEnvio' => $this->IdServicioEnvio,
            'IdOrigenAtencion' => $this->IdOrigenAtencion,
            'IdTipoGravedad' => $this->IdTipoGravedad,
            'IdEmpleado' => $this->IdEmpleado,
            'IdMotivoAtencion' => $this->IdMotivoAtencion,
            'IdDiagnosticoIngreso' => $this->IdDiagnosticoIngreso,
            'IdSubClasificacionDx' => $this->IdSubClasificacionDx,

            // PACIENTE
            'SinHistoria' => $this->SinHistoria,
            'IdDocIdentidad' => $this->IdDocIdentidad,
            'NroDocumento' => $this->NroDocumento,
            'ApellidosNombres' => $this->ApellidosNombres,
            'IdPaciente' => $this->IdPaciente,
            'IdTipoEdad' => $this->IdTipoEdad,
            'IdTipoSexo' => $this->IdTipoSexo,
            'Edad' => $this->Edad,

            'IdAnamnesis' => $this->IdAnamnesis,
            'IdAtencion' => $this->IdAtencion,
            'IdVisita' => $this->IdVisita,

            // ANAMNESIS
            'MotivoConsulta' => $this->MotivoConsulta,
            'TiempoEnfermedad' => $this->TiempoEnfermedad,
            'Relato' => $this->Relato,
            'Antecedentes' => $this->Antecedentes,
            'EFGeneral' => $this->EFGeneral,
            'EFRespiratorio' => $this->EFRespiratorio,
            'EFCardiovascular' => $this->EFCardiovascular,
            'EFAbdomen' => $this->EFAbdomen,
            'EFNeurologico' => $this->EFNeurologico,
            'EFGenitorurinario' => $this->EFGenitorurinario,
            'EFLocomotor' => $this->EFLocomotor,
            'EFOtros' => $this->EFOtros,
            'Evolucion' => $this->Evolucion,
            'created_at' => $this->created_at,

            // RELACIONES
            'Empleado' => $this->empleado->ApellidosNombres,
            'DiagnosticoIngreso' => $this->diagnosticoIngreso->CodigoNombre,

            'ServicioEnvio' => $this->servicioEnvio->Nombre,
            'EsObservacionEmergencia' => $this->servicioEnvio->EsObservacionEmergencia,
            'IdEspecialidad' => $this->servicioEnvio->IdEspecialidad,
        ];
    }
}
