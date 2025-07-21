<?php

namespace Modules\Susalud\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ConsultaRegafiAseguradoRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        $rules = [
            'coAseguradora' => 'required|string',
            'tiDocumento' => 'required|integer',
            'nuDocumento' => 'required|digits_between:8,15',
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
