<?php

namespace Modules\SISPRO\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PaqueteRequest extends FormRequest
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
            'Anio' => 'required',
            'Mes' => 'required',
            'IdPeriodo' => 'required|integer',
            'Correlativo' => 'required|digits:5'
            // 'Fuas' => 'required|array|min:1',
        ];
        return $rules;
    }

    // public function withValidator($validator)
    // {
    //     if( !$validator->fails() ) {
    //         $validator->after(function ($validator) {

    //         });
    //     }
    // }
}
