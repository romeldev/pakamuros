<?php

namespace Modules\Epidemio\Http\Requests\Diabetes;

use Illuminate\Foundation\Http\FormRequest;

class ComplicacionRequest extends FormRequest
{
    public function rules()
    {
        $rules = [
            'Evaluado'      => 'required',
            'Neuropatia'    => 'nullable',
            'NoProliferativa'    => 'nullable',
            'Proliferativa'    => 'nullable',
            'SinAmputacion'    => 'nullable',
            'ConAmputacion'    => 'nullable',
            'Hipoglicemia'    => 'nullable',
            'Nefropatia'    => 'nullable',
            'EnfIsquemica'    => 'nullable',
            'EnfCerebroVascular'    => 'nullable',
            'EnfArterial'    => 'nullable',
        ];
        return $rules;
    }

    public function attributes()
    {
        return [
            'Evaluado'      => 'Evaluado',
            'Neuropatia'    => 'Neuropatía',
            'NoProliferativa'    => 'Retinopatía No Proliferativa',
            'Proliferativa'    => 'Retinopatía Proliferativa',
            'SinAmputacion'    => 'sin Amputación',
            'ConAmputacion'    => 'con Amputación',
            'Hipoglicemia'    => 'Hipoglicemia',
            'Nefropatia'    => 'Nefropatía',
            'EnfIsquemica'    => 'Enfermedad Isquémica',
            'EnfCerebroVascular'    => 'Enfermedad Cerebro Vascular',
            'EnfArterial'    => 'Enfermedad Arterial',
        ];
    }
}
