<?php

namespace Modules\CentroQuirurgico\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class RQAnestesioShowResource extends JsonResource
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
            // ATENCION
            'IdSeguimiento'             => $this->IdSeguimiento,
            'IdTipo'                    => $this->IdTipo,
            'IdCuenta'                  => $this->IdCuenta,
            'IdPaciente'                => $this->IdPaciente,
            'IdEspecialidad'            => $this->IdEspecialidad,
            'IdDiagnostico'             => $this->IdDiagnostico,
            'IdProcedimiento'           => $this->IdProcedimiento,
            'IdTipoRiesgoCardio'        => $this->IdTipoRiesgoCardio,
            'IdTipoRiesgoEndocrino'     => $this->IdTipoRiesgoEndocrino,
            'IdTipoRiesgoNeumo'         => $this->IdTipoRiesgoNeumo,
            'IdTipoRiesgo'              => $this->IdTipoRiesgo,
            'Apto'                      => $this->Apto,
            'ProtesisDental'            => $this->ProtesisDental,
            'DescripcionEKG'            => $this->DescripcionEKG,
            'IdPlanAnestesico'          => $this->IdPlanAnestesico,
            'Indicaciones'              => $this->Indicaciones,
            'ASA'                       => $this->ASA,

            'CuentaInfo'                => $this->Atencion->InfoText,
            'CuentaColor'               => $this->Atencion->Cuenta->Estado->Color,
            'EspecialidadMed'           => $this->EspecialidadMedica->Nombre,
            'especialidadQX'            => $this->EspecialidadQX->Nombre,
            'Diagnostico'               => $this->Diagnostico->Descripcion,
            'Procedimiento'             => $this->Procedimiento->Nombre,
            'TipoRiesgo'                => $this->TipoRiesgo->Descripcion,
            'Antecedentes'              => $this->antecedentes(),
            'EF'                        => $this->examenFisico(),
            'Laboratorio'               => $this->laboratorio(),
            'Clinico'                   => $this->clinico(),
        ];
    }

    private function clinico()
    {
        return [
            'AperturaBucal' => $this->Clinico->AperturaBucal,
            'ProfusionMandibular' => $this->Clinico->ProfusionMandibular,
            'DistanciaTiromentoniana' => $this->Clinico->DistanciaTiromentoniana,
            'Retrognatia' => $this->Clinico->Retrognatia,
            'MovilidadCervical' => $this->Clinico->MovilidadCervical,
            'Mallampati' => $this->Clinico->Mallampati,
        ];
    }

    private function antecedentes()
    {
        return [
            'Quirurgicos' => $this->Antecedente->Quirurgicos,
            'Patologicos' => $this->Antecedente->Patologicos,
            'Obstetricos' => $this->Antecedente->Obstetricos,
            'Alergicos' => $this->Antecedente->Alergicos,
            'Familiares' => $this->Antecedente->Familiares,
            'Otros' => $this->Antecedente->Otros,
        ];
    }

    private function examenFisico()
    {
        return [
            'General' => $this->Fisico->General ?? null,
            'Cardiovascular' => $this->Fisico->Cardiovascular ?? null,
            'Neurologico' => $this->Fisico->Neurologico ?? null,
            'Locomotor' => $this->Fisico->Locomotor ?? null,
            'Respiratorio' => $this->Fisico->Respiratorio ?? null,
            'Abdomen' => $this->Fisico->Abdomen ?? null,
            'Genitourinario' => $this->Fisico->Genitourinario ?? null,
            'Otros' => $this->Fisico->Otros ?? null,
        ];
    }

    private function laboratorio()
    {
        return [
            'Hemoglobina' => $this->Laboratorio->Hemoglobina,
            'Hematocrito' => $this->Laboratorio->Hematocrito,
            'Plaquetas' => $this->Laboratorio->Plaquetas,
            'GrupoSanguineo' => $this->Laboratorio->GrupoSanguineo,
            'FactorRH' => $this->Laboratorio->FactorRH,
            'TiempoProtrombina' => $this->Laboratorio->TiempoProtrombina,
            'TiempoTromboplastina' => $this->Laboratorio->TiempoTromboplastina,
            'INR' => $this->Laboratorio->INR,
            'Glucosa' => $this->Laboratorio->Glucosa,
            'Urea' => $this->Laboratorio->Urea,
            'Creatinina' => $this->Laboratorio->Creatinina,
            'Sodio' => $this->Laboratorio->Sodio,
            'Potasio' => $this->Laboratorio->Potasio,
            'Cloro' => $this->Laboratorio->Cloro,
            'VIH' => $this->Laboratorio->VIH,
            'HepatitisB' => $this->Laboratorio->HepatitisB,
            'Sifilis' => $this->Laboratorio->Sifilis,
            'Otros' => $this->Laboratorio->Otros,
        ];
    }
}
