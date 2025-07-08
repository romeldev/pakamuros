<?php

namespace Modules\Enfermeria\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class KardexRegistroRequest extends FormRequest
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
            'IdKardex' => 'required|integer',
            'TipoRecurso' => 'required',
            'IdRecurso' => 'required|integer',
            'IdItem' => 'required|integer',
            'IdEmpleado' => 'required|integer',
            'Fecha' => 'required|date',
            'Hora' => 'required|date_format:H:i',
            'Cantidad' => 'required|numeric|gt:0',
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
