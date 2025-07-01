<?php

namespace Modules\Susalud\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ConsultaAseguradoCodigoRequest extends FormRequest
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
            // 'apPaternoPaciente' => 'nullable|string',
            // 'noPaciente' => 'nullable|string',
            'coAfPaciente' => 'required|string',
            // 'apMaternoPaciente' => 'nullable|string',
            // 'tiDocumento' => 'nullable|string',
            // 'nuDocumento' => 'nullable|string',
            'coProducto' => 'required|string',
            'deProducto' => 'required|string',
            'coInProducto' => 'nullable|string',
            'nuCobertura' => 'nullable|string',
            'deCobertura' => 'nullable|string',
            'caServicio' => 'nullable|string',
            'coCalservicio' => 'nullable|string',
            'beMaxInicial' => 'nullable|string',
            'coTiCobertura' => 'nullable|string',
            'coSuTiCobertura' => 'nullable|string',
            'coAplicativoTx' => 'nullable|string',
            'coEspecialidad' => 'nullable|string',
            'coParentesco' => 'required|string',
            'nuPlan' => 'nullable|string',
            'nuAutOrigen' => 'nullable|string',
            'tiAccidente' => 'nullable|string',
            'feAccidente' => 'nullable|string',
            'tiCaContratante' => 'nullable|string',
            'noPaContratante' => 'required|string',
            'noContratante' => 'required|string',
            'noMaContratante' => 'required|string',
            'tiDoContratante' => 'required|string',
            'idReContratante' => 'required|string',
            'coReContratante' => 'required|string',
        ];

        if($this->tiDocumento) {
            $rules['nuDocumento'] = 'required|digits_between:8,15';
        } else {
            $rules['apPaternoPaciente'] = 'required|string';
            $rules['noPaciente'] = 'required|string';
            $rules['apMaternoPaciente'] = 'nullable|string';
        }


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
