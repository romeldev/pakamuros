<?php

namespace Modules\ConsultaExterna\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class GestantePeriodoRequest extends FormRequest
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
            // 'IdAtencion' => 'required|integer',
            
            'CalculoEg' => 'required',
            'CalculoFpp' => 'required',

            'EgSem' => 'required|integer|gte:0',
            'EgDia' => 'required|integer|gte:0',

            'Fpp' => 'required|date',

            'PesoPreGestacional' => 'required|numeric|gt:0',

            'NroPartos' => 'nullable|integer',
            'NroPartosPretermino' => 'nullable|integer',
            'NroAbortos' => 'nullable|integer',
            'NroHijosVivos' => 'nullable|integer',
        ];


        if(!$this->Fur) {
            $rules['FechaEcografia'] = 'required|date';
        }

        if(!$this->FechaEcografia) {
            $rules['Fur'] = 'required|date';
        }

        if ($this->EmbarazoGemelar) {
            $rules['EmbarazoGemelarCant'] = 'required|integer|gt:1';
        }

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
