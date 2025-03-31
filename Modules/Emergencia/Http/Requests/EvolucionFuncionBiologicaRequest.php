<?php

namespace Modules\Emergencia\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class EvolucionFuncionBiologicaRequest extends FormRequest
{

    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        $rules = [
            'IdEvolucion' => 'required|integer',
        ];

        return $rules;
    }
}
