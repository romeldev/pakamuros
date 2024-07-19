<?php
namespace Modules\Epidemio\Http\Requests\Diabetes;

use Illuminate\Foundation\Http\FormRequest;

class SeguimientoRequest extends FormRequest
{
    public function rules()
    {
        $rules = [
            'IdPaciente'           => 'required|numeric|gt:0',
            'Edad'                 => 'required',
            'TelefonoAcompanante'  => 'nullable',
            'IdGradoInstruccion'   => 'required',
            'Asegurado'            => 'nullable',
            'IdTipoSeguro'         => 'nullable',
            'OtroSeguro'           => 'nullable',
            "EESS"                 => 'required',
        ];
        return $rules;
    }

    public function attributes()
    {
        return [
            'IdPaciente'           => 'Paciente',
            'Edad'                 => 'Edad',
            'TelefonoAcompanante'  => 'Teléfono Acompañante',
            'IdGradoInstruccion'   => 'Grado de Instrucción',
            'Asegurado'            => 'Asegurado',
            'IdTipoSeguro'         => 'Tipo Seguro',
            'OtroSeguro'           => 'Otro Seguro',
        ];
    }

    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            if ($this->Asegurado == 1) {
                if (!$this->IdTipoSeguro) {
                    $validator->errors()->add('IdTipoSeguro', 'El campo Tipo Seguro es requerido.');
                }else{
                    if ($this->IdTipoSeguro == 10 && !$this->OtroSeguro) {
                        $validator->errors()->add('OtroSeguro', 'El campo Otro Seguro es requerido.');
                    }
                }
            }
        });
    }
}
