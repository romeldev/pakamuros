<?php

namespace Modules\ConsultaExterna\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class TerapiaOrdenRequest extends FormRequest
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
            'IdServicio' => 'required|integer',
            'IdMedico' => 'required|integer',
            'Fecha' => 'required|date',
            'Estado' => 'required|integer',

            'IdTerapia' => 'required|integer',
            'Cantidad' => 'required|integer',
            'Frecuencia' => 'required',
            'Indicaciones' => 'required',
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
