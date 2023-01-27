<?php

namespace Modules\Emergencia\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class EvolucionDietaRequest extends FormRequest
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
            'IdEvolucion' => 'required|integer',
            'IdDietaTipoRacion' => 'required|integer',
            'IdDietaConsistencia' => 'required|integer',
            'IdDietaTipo1' => 'required|integer',
            'IdDietaTipo2' => 'required|integer',
            // 'VolToma' => 'required',
            'ProtToma' => 'nullable|numeric',
            // 'ObservacionDieta' => 'required',
            // 'ObservacionMenu' => 'required',
            // 'Fecha' => 'nullable|date',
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
