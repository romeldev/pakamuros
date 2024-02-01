<?php

namespace Modules\Common\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CatalogoProfesionRequest extends FormRequest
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
        $id = ($model = $this->route('catalogoProfesion'))? $model->IdProfesion: 'NULL';

        $rules = [
            'IdProfesion' => 'required|integer|gt:0|unique:CatalogoProfesiones,IdProfesion,'.$id.',IdProfesion',
            'IdColegio' => 'nullable|integer',
            'Descripcion' => 'required',
            'CodigoSis' => 'nullable',
            'CodigoRefcon' => 'nullable',
        ];

        return $rules;
    }
}
