<?php

namespace Modules\Obstetricia\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class TurnoRequest extends FormRequest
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
        $id = $this->Id;
        $rules = [
            'Codigo' => 'required|unique:enfTurnos,codigo,'.$id,
            'Descripcion' => 'required',
            'Inicio' => 'required|date_format:H:i',
            'Fin' => 'required|date_format:H:i'
        ];

        return $rules;
    }

    public function withValidator($validator)
    {
        if( !$validator->fails() ) {
            $validator->after(function ($validator) {

            });
        }
    }
}
