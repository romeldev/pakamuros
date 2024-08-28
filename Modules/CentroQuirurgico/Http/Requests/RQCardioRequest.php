<?php

namespace Modules\CentroQuirurgico\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RQCardioRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            "IdSeguimiento"                     => "nullable",
            "IdCuenta"                          => "required",
            "IdPaciente"                        => "required",
            "IdEspecialidadMed"                 => "required",
            "IdEspecialidadQX"                  => "required",
            "IdDiagnostico"                     => "required",
            "IdProcedimiento"                   => "required",
            "DescripcionEKG"                    => "nullable",
            "IdTipoRiesgo"                      => "nullable",
            "Apto"                              => "required",
            "Indicaciones"                      => "nullable",
            "Antecedentes.Quirurgicos"          => "nullable",
            "Antecedentes.Patologicos"          => "nullable",
            "Antecedentes.Obstetricos"          => "nullable",
            "Antecedentes.Alergicos"            => "nullable",
            "Antecedentes.Familiares"           => "nullable",
            "Antecedentes.Otros"                => "nullable",
            "EF.General"                        => "nullable",
            "EF.Cardiovascular"                 => "nullable",
            "EF.Neurologico"                    => "nullable",
            "EF.Locomotor"                      => "nullable",
            "EF.Respiratorio"                   => "nullable",
            "EF.Abdomen"                        => "nullable",
            "EF.Genitourinario"                 => "nullable",
            "EF.Otros"                          => "nullable",
            "Laboratorio.Hemoglobina"           => "nullable",
            "Laboratorio.Hematocrito"           => "nullable",
            "Laboratorio.Plaquetas"             => "nullable",
            "Laboratorio.GrupoSanguineo"        => "nullable",
            "Laboratorio.FactorRH"              => "nullable",
            "Laboratorio.TiempoProtrombina"     => "nullable",
            "Laboratorio.TiempoTromboplastina"  => "nullable",
            "Laboratorio.INR"                   => "nullable",
            "Laboratorio.Glucosa"               => "nullable",
            "Laboratorio.Urea"                  => "nullable",
            "Laboratorio.Creatinina"            => "nullable",
            "Laboratorio.Sodio"                 => "nullable",
            "Laboratorio.Potasio"               => "nullable",
            "Laboratorio.Cloro"                 => "nullable",
            "Laboratorio.VIH"                   => "nullable",
            "Laboratorio.HepatitisB"            => "nullable",
            "Laboratorio.Sifilis"               => "nullable",
            "Laboratorio.Otros"                 => "nullable",
        ];
    }

    public function attributes()
    {
        return [
            "IdSeguimiento"                     => "Seguimiento",
            "IdCuenta"                          => "Cuenta",
            "IdPaciente"                        => "Paciente",
            "IdEspecialidadMed"                 => "Especialidad Medica",
            "IdEspecialidadQX"                  => "Especialidad QX",
            "IdDiagnostico"                     => "Diagnostico",
            "IdProcedimiento"                   => "Procedimiento",
            "DescripcionEKG"                    => "Descripcion de EKG",
            "IdTipoRiesgo"                      => "Tipo de Riesgo",
            "Apto"                              => "Apto",
            "Indicaciones"                      => "Indicaciones",
            "Antecedentes.Quirurgicos"          => "Antecedentes Quirurgicos",
            "Antecedentes.Patologicos"          => "Antecedentes Patologicos",
            "Antecedentes.Obstetricos"          => "Antecedentes Obstetricos",
            "Antecedentes.Alergicos"            => "Antecedentes Alergicos",
            "Antecedentes.Familiares"           => "Antecedentes Familiares",
            "Antecedentes.Otros"                => "Antecedentes Otros",
            "EF.General"                        => "Examen Fisico General",
            "EF.Cardiovascular"                 => "Examen Fisico Cardiovascular",
            "EF.Neurologico"                    => "Examen Fisico Neurologico",
            "EF.Locomotor"                      => "Examen Fisico Locomotor",
            "EF.Respiratorio"                   => "Examen Fisico Respiratorio",
            "EF.Abdomen"                        => "Examen Fisico Abdomen",
            "EF.Genitourinario"                 => "Examen Fisico Genitourinario",
            "EF.Otros"                          => "Examen Fisico Otros",
            "Laboratorio.Hemoglobina"           => "Hemoglobina",
            "Laboratorio.Hematocrito"           => "Hematocrito",
            "Laboratorio.Plaquetas"             => "Plaquetas",
            "Laboratorio.GrupoSanguineo"        => "Grupo Sanguineo",
            "Laboratorio.FactorRH"              => "Factor RH",
            "Laboratorio.TiempoProtrombina"     => "Tiempo de Protrombina",
            "Laboratorio.TiempoTromboplastina"  => "Tiempo de Tromboplastina",
            "Laboratorio.INR"                   => "INR",
            "Laboratorio.Glucosa"               => "Glucosa",
            "Laboratorio.Urea"                  => "Urea",
            "Laboratorio.Creatinina"            => "Creatinina",
            "Laboratorio.Sodio"                 => "Sodio",
            "Laboratorio.Potasio"               => "Potasio",
            "Laboratorio.Cloro"                 => "Cloro",
            "Laboratorio.VIH"                   => "VIH",
            "Laboratorio.HepatitisB"            => "Hepatitis B",
            "Laboratorio.Sifilis"               => "Sifilis",
            "Laboratorio.Otros"                 => "Otros",
        ];
    }

}
