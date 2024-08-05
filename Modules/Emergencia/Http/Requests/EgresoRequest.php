<?php

namespace Modules\Emergencia\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class EgresoRequest extends FormRequest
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
            'IdAtencion' => 'required|integer|exists:sigh.Atenciones,IdAtencion',
            'IdServicio' => 'required',
            'IdMedico' => 'required',
            'IdMedico' => 'required',
            'Fecha' => 'required|date',
            'IdCama' => 'nullable|integer',
            'IdDestino' => 'required|integer',
            'IdTipo' => 'required|integer',
            'IdCondicion' => 'required|integer',
            'NroActaDef' => 'nullable|string',

            // informacion medica
            'Enfermedad' => 'required',
            'Procedimientos' => 'required',
            'Tratamientos' => 'required',
            'Pronostico' => 'required',
            'Recomendaciones' => 'required',

            'Diagnosticos' => 'required|array|min:1',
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
