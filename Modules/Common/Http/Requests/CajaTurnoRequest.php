<?php

namespace Modules\Common\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CajaTurnoRequest extends FormRequest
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
        $id = ($model = $this->route('cajaturno'))? $model->id: 'NULL';

        $rules = [
            'descripcion' => 'required|unique:caja_turno,descripcion,'.$id.',id',

        ];

        return $rules;
    }
}
