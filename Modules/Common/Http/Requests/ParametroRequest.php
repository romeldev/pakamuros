<?php

namespace Modules\Common\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ParametroRequest extends FormRequest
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
        $id = ($model = $this->route('parametro'))? $model->IdParametro: 'NULL';

        $rules = [
            'Tipo' => 'required',
            'Codigo' => 'required|unique:sigh.Parametros,Codigo,'.$id.',IdParametro,Tipo,'.$this->Tipo,
        ];

        return $rules;
    }
}
