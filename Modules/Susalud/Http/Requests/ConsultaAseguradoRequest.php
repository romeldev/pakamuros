<?php

namespace Modules\Susalud\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ConsultaAseguradoRequest extends FormRequest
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
        ];

        if($this->tiDocumento) {
            $rules['nuDocumento'] = 'required|digits_between:8,15';
        } else {
            $rules['apPaternoPaciente'] = 'required|string';
            $rules['noPaciente'] = 'required|string';
            $rules['apMaternoPaciente'] = 'sometimes|string';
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
