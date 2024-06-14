<?php

namespace Modules\Enfermeria\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class Egreso24Request extends FormRequest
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
            'Diuresis' => 'required|numeric',
            'Deposicion' => 'required|numeric',
            'Vomito' => 'required|numeric',
            'Aspiracion' => 'required|numeric',
            'Drenaje' => 'required|numeric',
            'Otros1' => 'required|numeric',
            'Otros2' => 'required|numeric',
            'IdEstancia' => 'required|integer',
            'SecEstancia' => 'required|integer',
            'IdResponsable' => 'required|integer',
            'FechaRegistro' => 'required|date',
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
