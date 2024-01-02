<?php

namespace Modules\Common\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PuntoCargaRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {   
        $rules = [
            'IdPuntoCarga' => 'required|numeric|unique:sigh.FactPuntosCarga,IdPuntoCarga,'.$this->IdPuntoCarga.',IdPuntoCarga',
            'Descripcion'   => 'required',
            'TipoPunto'     => 'nullable|size:1'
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
