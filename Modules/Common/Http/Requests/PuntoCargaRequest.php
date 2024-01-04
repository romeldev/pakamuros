<?php

namespace Modules\Common\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PuntoCargaRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {   
        //$puntoCargaId = $this->route('punto_carga');
        $id  = ($model = $this->route('puntoCarga'))? $model->IdPuntoCarga: 'NULL';
        $rules = [
            'IdPuntoCarga' => 'required|numeric|unique:sigh.FactPuntosCarga,IdPuntoCarga,' . $id.',IdPuntoCarga',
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
