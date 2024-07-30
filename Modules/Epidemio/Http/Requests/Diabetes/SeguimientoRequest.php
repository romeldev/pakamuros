<?php

namespace Modules\Epidemio\Http\Requests\Diabetes;

use Illuminate\Foundation\Http\FormRequest;
use Modules\Epidemio\Models\EpiPaciente;

use function PHPUnit\Framework\returnSelf;

class SeguimientoRequest extends FormRequest
{
    public function rules()
    {
        $rules = [
            'IdCuentaAtencion'     => 'required|numeric|gt:0',
            'IdPaciente'           => 'required|numeric|gt:0',
            'Edad'                 => 'required',
            'Telefono'             => 'required',
            'TelefonoAcompanante'  => 'nullable',
            'IdGradoInstruccion'   => 'required',
            'Asegurado'            => 'nullable',
            'IdTipoSeguro'         => 'nullable',
            'OtroSeguro'           => 'nullable',
            "EESS"                 => 'required',
            "EsControl"            => 'required',
        ];
        return $rules;
    }

    public function attributes()
    {
        return [
            'IdCuentaAtencion'     => 'N° Cuenta',
            'IdPaciente'           => 'Paciente',
            'Edad'                 => 'Edad',
            'TelefonoAcompanante'  => 'Teléfono Acompañante',
            'IdGradoInstruccion'   => 'Grado de Instrucción',
            'Asegurado'            => 'Asegurado',
            'IdTipoSeguro'         => 'Tipo Seguro',
            'OtroSeguro'           => 'Otro Seguro',
            "EESS"                 => 'Establecimiento de Salud',
        ];
    }

    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            $this->validateControl($validator);
            if ($this->Asegurado == 1) {
                if (!$this->IdTipoSeguro) {
                    $validator->errors()->add('IdTipoSeguro', 'El campo Tipo Seguro es requerido.');
                } else {
                    if ($this->IdTipoSeguro == 10 && !$this->OtroSeguro) {
                        $validator->errors()->add('OtroSeguro', 'El campo Otro Seguro es requerido.');
                    }
                }
            }
        });
    }

    public function validateControl($validator)
    {
        if ($this->EsControl) return;
        $IdPaciente = $this->IdPaciente;
        $paciente = EpiPaciente::find($IdPaciente);
        $captaciones = $paciente->captaciones;
        $current_year = date('Y');
        $current_captacion = $captaciones->filter(function ($value) use ($current_year) {
            return $value->created_at->year == $current_year;
        });
        if ($current_captacion->count() == 0) return;
        $validator->errors()->add('IdPaciente', 'El paciente ya tiene un registro de captación en el año actual');
    }
}
