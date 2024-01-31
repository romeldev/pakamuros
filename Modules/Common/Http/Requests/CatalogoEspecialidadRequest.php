<?php

namespace Modules\Common\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CatalogoEspecialidadRequest extends FormRequest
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
        $id = ($model = $this->route('catalogoEspecialidad'))? $model->IdEspecialidad: 'NULL';

        $rules = [
            'IdEspecialidad' => 'required|integer|gt:0|unique:CatalogoEspecialidades,IdEspecialidad,'.$id.',IdEspecialidad',
            'IdColegio' => 'nullable|integer',
            'Descripcion' => 'required',
            'CodigoSis' => 'nullable',
            'CodigoRefcon' => 'nullable',
        ];

        return $rules;
    }
}
