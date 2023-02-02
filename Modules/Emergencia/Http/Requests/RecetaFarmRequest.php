<?php

namespace Modules\Emergencia\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RecetaFarmRequest extends FormRequest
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
            'detalles' => 'required|array|min:1',
            'detalles.*.IdItem' => 'required',
            'detalles.*.IdDiagnostico' => 'required',
            'detalles.*.Cantidad' => 'required|integer|gt:0',
            'detalles.*.IdVia' => 'required|integer',
            'detalles.*.IdDosis' => 'required|integer',
            'detalles.*.Frecuencia' => 'required',
            'IdEvolucion' => 'nullable|integer',
        ];
        return $rules;
    }
}
