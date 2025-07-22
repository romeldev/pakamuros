<?php

namespace Modules\His\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProgramacionMedicaRequest extends FormRequest
{

    public function rules()
    {   

        $rules = [
            'IdMedico'   => 'required|numeric',
            'Fecha'     => 'required|date',
        ];
        return $rules;
    }

    public function authorize()
    {
        return true;
    }

}
