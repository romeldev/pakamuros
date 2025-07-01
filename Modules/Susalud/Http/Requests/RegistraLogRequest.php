<?php

namespace Modules\Susalud\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RegistraLogRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        $rules = [
            'idReceptor' => 'required|string',
            'apPaternoPaciente' => 'required|string',
            'noPaciente' => 'required|string',
            'coAfPaciente' => 'required|string',
            'apMaternoPaciente' => 'nullable|string',
            'coEsPaciente' => 'required|string',
            'tiDoPaciente' => 'required|string',
            'nuDoPaciente' => 'required|string',
            'nuContratoPaciente' => 'nullable|string',
            'coTiPolizaAfiliacion' => 'nullable|string',
            'coProducto' => 'required|string',
            'nuPlan' => 'required|string',
            'coParentesco' => 'required|string',
            'feNacimiento' => 'required|string',
            'genero' => 'nullable|string',
            'feIniVigencia' => 'required|string',
            'nuCobertura' => 'required|string',
            'deCobertura' => 'nullable|string',
            'caContratante' => 'required|string',
            'tiDoContratante' => 'required|string',
            'idReContratante' => 'required|string',
            'rucContratante' => 'required|string',
            'coAfiliadoTitular' => 'required|string',
            'caResponsableAut' => 'required|string',
            'noPaResponsableAut' => 'required|string',
            'noResponsableAut' => 'required|string',
            'noMaResponsableAut' => 'nullable|string',
            'tiDoResponsableAut' => 'nullable|string',
            'nuDoResponsableAut' => 'nullable|string',
            'nuAutorizacion' => 'required|string',
            'feHoAutorizacion' => 'required|string',
            'beMaxInicial' => 'required|string',
            'coPagoFijo' => 'required|string',
            'coPagoVariable' => 'nullable|string',
            'flagCartaGarantia' => 'required|string',
            'deFlagCartaGarantia' => 'nullable|string',
        ];

        return $rules;
    }

    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }
}
