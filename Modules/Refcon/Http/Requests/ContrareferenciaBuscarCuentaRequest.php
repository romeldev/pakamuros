<?php

namespace Modules\Refcon\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ContrareferenciaBuscarCuentaRequest extends FormRequest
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
            'NroCuenta' => 'required|integer|exists:sigh.Atenciones,IdCuentaAtencion',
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
