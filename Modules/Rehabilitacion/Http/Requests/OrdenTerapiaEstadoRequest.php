<?php

namespace Modules\Rehabilitacion\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class OrdenTerapiaEstadoRequest extends FormRequest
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
        $rules = [
            'IdOrdenTerapia' => 'required|integer',
            'Estado' => 'required|integer',
            'Evolucion' => 'required|integer',
            // 'Observacion' => 'required',
        ];

        return $rules;
    }
}
