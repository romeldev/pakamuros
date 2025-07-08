<?php

namespace Modules\Enfermeria\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CampoSubEscalaRequest extends FormRequest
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
        $id = ($model = $this->route('camposubescala'))? $model->IdCampo: 'NULL';

        $rules = [

            'Descripcion' => 'required|string|min:5|max:50',
            'Idsubescala' => 'required|integer',
        ];

        return $rules;
    }
}
