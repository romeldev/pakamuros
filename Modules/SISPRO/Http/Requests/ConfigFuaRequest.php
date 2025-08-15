<?php

namespace Modules\SISPRO\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ConfigFuaRequest extends FormRequest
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
            'CorreWeb.Inicial' => 'required|integer',
            'CorreWeb.Final' => 'required|integer|gt:CorreWeb.Inicial',
            'CorreWeb.Actual' => 'required|integer|gt:CorreWeb.Inicial|lt:CorreWeb.Final',
            'CorreWeb.Disa' => 'required|integer',
            'CorreWeb.Lote' => 'required|integer',

            'CorreDesk.Inicial' => 'required|integer',
            'CorreDesk.Final' => 'required|integer|gt:CorreDesk.Inicial',
            'CorreDesk.Actual' => 'required|integer|gt:CorreDesk.Inicial|lt:CorreDesk.Final',
            'CorreDesk.Disa' => 'required|integer',
            'CorreDesk.Lote' => 'required|integer',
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
