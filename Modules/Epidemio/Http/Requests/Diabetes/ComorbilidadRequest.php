<?php

namespace Modules\Epidemio\Http\Requests\Diabetes;

use Illuminate\Foundation\Http\FormRequest;

class ComorbilidadRequest extends FormRequest
{
    public function rules()
    {
        $rules = [
            'HipertensionArt'    => 'nullable',
            'Obesidad'           => 'nullable',
            'Dislipidemia'        => 'nullable',
            'Anemia'             => 'nullable',
            'HigadoGraso'        => 'nullable',
            'EnfTiroidea'        => 'nullable',
            'Tuberculosis'       => 'nullable',
            'Tabaquismo'         => 'nullable',
            'Cancer'             => 'nullable',
            'OtroCancer'         => 'nullable',
            'Otros'              => 'nullable',
            'OtraComorbilidad'   => 'nullable',
        ];
        return $rules;
    }

    public function attributes()
    {
        return [
            'HipertensionArt'    => 'Hipertensión Arterial',
            'Obesidad'           => 'Obesidad',
            'Dislipidemia'        => 'Dislipidemia',
            'Anemia'             => 'Anemia',
            'HigadoGraso'        => 'Hígado Graso',
            'EnfTiroidea'        => 'Enfermedad Tiroidea',
            'Tuberculosis'       => 'Tuberculosis',
            'Tabaquismo'         => 'Tabaquismo',
            'Cancer'             => 'Cáncer',
            'OtroCancer'         => 'Otro Cáncer',
            'Otros'              => 'Otros',
            'OtraComorbilidad'   => 'Otra Comorbilidad',
        ];
    }

    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            if ($this->Otros == 1 && !$this->OtraComorbilidad) {
                $validator->errors()->add('OtraComorbilidad', 'El campo Otra Comorbilidad es obligatorio.');
            }
        });
    }
}
