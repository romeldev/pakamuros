<?php

namespace Modules\Emergencia\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RecetaServRequest extends FormRequest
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
            'IdServicio' => 'required',
            'IdMedico' => 'required',
            'IdCuenta' => 'required',
            'IdPuntoCarga' => 'required',
            'IdEvolucion' => 'nullable|integer',
            'Detalles' => 'required|array|min:1',
            'Detalles.*.IdItem' => 'required',
            'Detalles.*.IdDiagnostico' => 'required',
            'Detalles.*.Cantidad' => 'required|integer|gt:0',
        ];
        return $rules;
    }
}
