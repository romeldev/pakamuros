<?php

namespace Modules\His\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Modules\ConsultaExterna\Models\HisLab;

class OtraActividadRequest extends FormRequest
{

    public function rules()
    {   

        $rules = [
            'IdAtencion'   => 'required|numeric',
            'IdProducto'   => [
                'required','numeric',
                Rule::unique('OtrasActividades')->where(function ($query) {
                    return $query->where('IdAtencion', request('IdAtencion'));
                })->ignore($this->Id),
            ],
            'IdSubclasificacionDx'   => 'required|numeric',

            'LabNumeric'   => $this->getLabValidation('IdHisLab'),
            'Lab2Numeric'  => $this->getLabValidation('IdHisLab2'),
            'Lab3Numeric'  => $this->getLabValidation('IdHisLab3'),
        ];
        return $rules;
    }

    public function authorize()
    {
        return true;
    }

    private function getLabValidation($labField)
    {
        return [
            'nullable',
            Rule::requiredIf(function () use ($labField) {
                $hisLab = $this->{$labField} ? HisLab::find($this->{$labField}) : null;
                return $hisLab && $hisLab->Codigo == 999999;
            }),
            'numeric'
        ];
    }
}
