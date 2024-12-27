<?php

namespace Modules\Common\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RegimenLaboralRequest extends FormRequest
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
        $id = ($model = $this->route('regimenlaboral'))? $model->IdRegimen: 'NULL';

        $rules = [

            'Descripcion' => 'required|string|max:100|unique:sigh.RegimenLaboral,Descripcion,' . $id.',IdRegimen',
            'Estado' =>  'required|boolean',
            'Codigo' => 'string|min:2|max:6|required',

        ];

        return $rules;
    }
}
