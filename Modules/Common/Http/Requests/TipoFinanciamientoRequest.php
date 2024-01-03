<?php

namespace Modules\Common\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class TipoFinanciamientoRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        $id  = ($model = $this->route('tipoFinanciamiento'))? $model->IdTipoFinanciamiento: 'NULL';
        $rules = [
            'IdTipoFinanciamiento'      => 'required|numeric|unique:sigh.TiposFinanciamiento,IdTipoFinanciamiento,' . $id.',IdTipoFinanciamiento',
            'Descripcion'               => 'required',
            'GeneraPago'                => 'required',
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
