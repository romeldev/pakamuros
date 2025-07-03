<?php

namespace Modules\Enfermeria\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class EscalaCrudRequest extends FormRequest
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
        $id = ($model = $this->route('escalaList'))? $model->Id: 'NULL';

        $rules = [

            'Descripcion' => 'required|string|min:10|max:50|unique:EnfEscala,Descripcion,' . $id.',Id',
            'Codigo' => 'required|string|min:2|max:6|unique:EnfEscala,Codigo,' . $id.',Id',
            'Menor' => 'required|integer|min:0|max:120',
            'Mayor' => 'required|integer|min:0|max:120',
            'IdEdadMenor' => 'required|integer',
            'IdEdadMayor' => 'required|integer'

        ];

        return $rules;
    }
}
