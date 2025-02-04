<?php

namespace Modules\Enfermeria\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ValorCampoRequest extends FormRequest
{
    /**
     * Determina si el usuario tiene autorización
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     *  Reglas de validación que se aplicaran al request
     * @return array
     */
    public function rules()
    {
        $id = ($model = $this->route('valorcampo'))? $model->IdValorCampo: 'NULL';

        $rules = [

            'Descripcion' => 'required|string|min:2|max:150',
            'IdCampo' => 'required|integer',
            'Valor' => 'required|integer|min:0|max:10',
        ];

        return $rules;
    }
}
