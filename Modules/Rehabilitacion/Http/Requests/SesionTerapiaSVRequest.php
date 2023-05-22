<?php

namespace Modules\Rehabilitacion\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SesionTerapiaSVRequest extends FormRequest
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
            'PresionSistolica' => 'required|numeric|gt:0',
            'PresionDiastolica' => 'required|numeric|gt:0',
            'Temp' => 'required|numeric|gt:0',
            'Peso' => 'required|numeric|gt:0',
            'Talla' => 'required|numeric|gt:0',
            'Pulso' => 'required|numeric|gt:0',
            'Sato2' => 'required|numeric|gt:0',
            'Fc' => 'required|numeric|gt:0',
            'Fr' => 'required|numeric|gt:0',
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
