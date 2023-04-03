<?php

namespace Modules\Emergencia\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PreAltaRequest extends FormRequest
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
            'IdAtencion' => 'required|integer',
            'IdTipo' => 'required|integer',
            'IdCondicion' => 'required|integer',
            'IdDestino' => 'required',
            'IdMedico' => 'required',
            'Fecha' => 'required|date',
        ];

        return $rules;
    }
}
