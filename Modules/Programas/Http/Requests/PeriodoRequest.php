<?php

namespace Modules\Programas\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PeriodoRequest extends FormRequest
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
        $id = ($model = $this->route('programa'))? $model->IdPrograma: 'NULL';

        $rules = [
            'IdPrograma' => 'required|integer|exists:pro_programas,IdPrograma',
            'FechaApertura' => 'required|date',
            'IdAtencionApertura' => 'required|integer|unique:pro_periodos,IdAtencionApertura,'.$id.',IdPeriodo,IdPrograma,'.$this->IdPrograma,
            'IdPaciente' => 'required|integer',
        ];

        return $rules;
    }
}
