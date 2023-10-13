<?php

namespace Modules\General\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class DiagnosticoRequest extends FormRequest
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
        $id = ($model = $this->route('diagnostico'))? $model->IdDiagnostico: 'NULL';

        $rules = [
            'Nombre' => "required|unique:sigh.Diagnosticos,nombre,$id,IdDiagnostico",
        ];

        return $rules;
    }
}
