<?php

namespace Modules\Common\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class TipoDiagnosticoRequest extends FormRequest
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
        $id = ($model = $this->route('tipodiagnostico'))? $model->IdTipoDiagnostico: 'NULL';

        $rules = [

            'Descripcion' => 'required|string|max:100|unique:sigh.TipoDiagnostico,Descripcion,' . $id.',IdTipoDiagnostico',
            'Codigo' => 'nullable|string|max:10|unique:sigh.TipoDiagnostico,Codigo,' . $id.',IdTipoDiagnostico',

        ];

        return $rules;
    }
}
