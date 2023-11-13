<?php

namespace Modules\ConsultaExterna\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class GestanteControlRequest extends FormRequest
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
            'IdControl' => 'required|integer',
            'IdAtencion' => 'required|integer',
            'FechaHoraControl' => 'required|date',
            'EdadGestacional' => 'required|digits_between:1,42',
            'PesoMadre' => 'required|numeric|gt:0',
            'Temperatura' => 'required|numeric|gt:0',
            'PresionArterial' => 'required|string',
            'PulsoMaterno' => 'required|integer|gt:0',
            'AlturaUterina' => 'required|numeric|gt:0',

            'FechaCita' => 'nullable|date',
        ];

        return $rules;
    }

    public function withValidator($validator)
    {
        if (!$validator->fails()) {
            $validator->after(function ($validator) {
            });
        }
    }
}
