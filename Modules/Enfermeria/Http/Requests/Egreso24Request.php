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
            'IdEstancia' => 'required|integer',
            'FechaRegistro' => 'required|date',
            'Detalles' => 'required|array|min:1',
            'Detalles.*.Codigo' => 'required|string',
            'Detalles.*.Valor' => 'required|numeric',
            'Detalles.*.Descripcion' => 'required|string',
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
