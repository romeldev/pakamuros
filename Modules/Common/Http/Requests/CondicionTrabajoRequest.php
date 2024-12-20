<?php

namespace Modules\Common\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CondicionTrabajoRequest extends FormRequest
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
        $id = ($model = $this->route('condiciontrabajo'))? $model->IdCondicionTrabajo: 'NULL';

        $rules = [

            'Descripcion' => 'required|string|max:100|unique:sigh.TiposCondicionTrabajo,Descripcion,' . $id.',IdCondicionTrabajo',
            'Estado' => 'required|boolean',
            // 'IdCondicionHis' => 'nullable|integer',

        ];

        return $rules;
    }
}
