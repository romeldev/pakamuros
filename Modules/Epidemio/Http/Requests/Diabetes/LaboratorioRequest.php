<?php

namespace Modules\Epidemio\Http\Requests\Diabetes;

use Illuminate\Foundation\Http\FormRequest;

class LaboratorioRequest extends FormRequest
{
    public function rules()
    {
        $rules = [
            'Glicemia'    => 'nullable',
            'GlicemiaPostPrandial'        => 'nullable',
            'TTG'    => 'nullable',
            'HemoGlicolisada'    => 'nullable',
            'Microalbuminuria'    => 'nullable',
            'Proteinuria'    => 'nullable',
            'ColesterolLDL'    => 'nullable',
            'ColesterolHDL'    => 'nullable',
            'ColesterolTotal'    => 'nullable',
            'Trigliceridos'    => 'nullable',
            'CreatininaSerica'    => 'nullable',
            'IdEstadoCaso'    => 'required',
        ];
        return $rules;
    }

    public function attributes()
    {
        return [
            'Glicemia'    => 'Glicemia',
            'GlicemiaPostPrandial'        => 'Glicemia Post Prandial',
            'TTG'    => 'TTG',
            'HemoGlicolisada'    => 'Hemo Glicolisada',
            'Microalbuminuria'    => 'Microalbuminuria',
            'Proteinuria'    => 'Proteinuria',
            'ColesterolLDL'    => 'Colesterol LDL',
            'ColesterolHDL'    => 'Colesterol HDL',
            'ColesterolTotal'    => 'Colesterol Total',
            'Trigliceridos'    => 'Trigliceridos',
            'CreatininaSerica'    => 'Creatinina Serica',
            'IdEstadoCaso'    => 'Estado del Caso',
        ];
    }
}
