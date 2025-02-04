<?php

namespace Modules\Enfermeria\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SubEscalaRequest extends FormRequest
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
        $id = ($model = $this->route('subescala'))? $model->IdSubescala: 'NULL';

        $rules = [

            'Descripcion' => 'required|string|min:5|max:30',
            'IdEscala' => 'required|integer',
            'Comentario' => 'nullable|string|min:5|max:100',
            'Puntaje' => 'nullable|integer',
        ];

        return $rules;
    }
}
