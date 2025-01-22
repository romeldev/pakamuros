<?php

namespace Modules\Common\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class TipoEmpleadoRequest extends FormRequest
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
        $id = ($model = $this->route('tipoEmpleado'))? $model->IdTipoEmpleado: 'NULL';

        $rules = [
            'Descripcion' => 'required|unique:sigh.TiposEmpleado,Descripcion,'.$id.',IdTipoEmpleado|max:100',
            'TipoEmpleadoSis' => 'nullable|string|digits_between:1,2',
            //'TipoEmpleadoHis' => 'nullable|string|digits_between:1,2',
            'TipoEmpleadoHis' => 'required|integer',
            'EsProgramado' => 'nullable|boolean',
            'EsColegiatura' => 'nullable|boolean',
        ];

        return $rules;
    }
}
