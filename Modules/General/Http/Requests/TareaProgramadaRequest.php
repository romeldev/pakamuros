<?php

namespace Modules\General\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class TareaProgramadaRequest extends FormRequest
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
        return [
            'Class' => 'required|string',
            'DiaEjecucion' => 'nullable|numeric',
            'TiempoEjecucion' => 'required|date_format:H:i',
            'IdEmpleado' => 'required|integer',
        ];
    }
}
