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
        $id = ($model = $this->route('gestanteControl'))? $model->IdControl: 'NULL';

        $rules = [
            'IdPeriodo' => 'required|integer',
            'IdAtencion' => 'required|integer',
            'Numero' => "required|integer|unique:gestante_controles,Numero,{$id},IdControl,IdPeriodo,{$this->IdPeriodo}",
            'FechaHoraControl' => 'required|date',
            'EgSem' => 'required|integer|digits_between:1,42',
            // 'EgDia' => 'nullable|digits_between:0,7',
            'PesoMadre' => 'required|numeric|gt:0',
            'Temperatura' => 'required|numeric|gt:0',
            'PresionArterial' => 'required|string',
            'PulsoMaterno' => 'required|integer|gt:0',
            'AlturaUterina' => 'nullable|numeric|gt:0',

            'FechaCita' => 'nullable|date',
            'AlturaUterina' => 'nullable|numeric|gt:0',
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
