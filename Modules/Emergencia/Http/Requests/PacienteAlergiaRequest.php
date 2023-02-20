<?php

namespace Modules\Emergencia\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PacienteAlergiaRequest extends FormRequest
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
            'IdPaciente' => 'required|integer',
            'TieneAlergias' => "required",
            // 'Alergias' => 'required',
        ];

        if($this->TieneAlergias=='SI') {
            $rules['Alergias'] = 'required';
        }
        return $rules;
    }
}
