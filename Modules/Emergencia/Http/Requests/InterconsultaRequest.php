<?php

namespace Modules\Emergencia\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class InterconsultaRequest extends FormRequest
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
            'IdAtencion'=> 'required',
            'IdEstancia'=> 'required',
            'IdServicio'=> 'required',
            'IdMedico'=> 'required',
            'MotivoSolicitud'=> 'required',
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
