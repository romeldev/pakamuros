<?php
namespace Modules\Epidemio\Http\Requests\Diabetes;

use Illuminate\Foundation\Http\FormRequest;

class CaptacionRequest extends FormRequest
{
    public function rules()
    {
        $rules = [
            // 'IdSeguimiento'     => 'required|numeric|gt:0',
            'FechaCaptacion'    => 'required',
            'IdTipoCaso'        => 'required',
            'TiempoEnfAnios'    => 'required',
            'TiempoEnfMeses'    => 'required',
            'IdTipoDiabetes'    => 'required',
            'OtroTipoDiabetes'  => 'nullable',
            'Peso'              => 'required|numeric',
            'Talla'             => 'required|numeric',
            'IMC'               => 'nullable',
            'PerimetroCintura'  => 'nullable',
            'Presion'           => 'required',
            'NroConsultas'      => 'required',
            'NroHospi'          => 'required',
        ];
        return $rules;
    }

    public function attributes()
    {
        return [
            // 'IdSeguimiento'     => 'Seguimiento',
            'FechaCaptacion'    => 'Fecha de Captación',
            'IdTipoCaso'        => 'Tipo de Caso',
            'TiempoEnfAnios'    => 'Tiempo de Enfermedad (años)',
            'TiempoEnfMeses'    => 'Tiempo de Enfermedad (meses)',
            'IdTipoDiabetes'    => 'Tipo de Diabetes',
            'OtroTipoDiabetes'  => 'Otro Tipo de Diabetes',
            'Peso'              => 'Peso',
            'Talla'             => 'Talla',
            'IMC'               => 'IMC',
            'PerimetroCintura'  => 'Perímetro de Cintura',
            'Presion'           => 'Presión',
            'NroConsultas'      => 'Número de Consultas',
            'NroHospi'          => 'Número de Hospitalizaciones',
        ];
    }

    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            if ($this->IdTipoDiabetes == 7 && !$this->OtroTipoDiabetes) {
                $validator->errors()->add('OtroTipoDiabetes', 'El campo Otro Tipo de Diabetes es obligatorio.');
            }
        });
    }
}
