<?php

namespace Modules\Common\Http\Requests;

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
            'IdEvolucion' => 'nullable|integer',
            'IdServicio' => 'required',
            'IdMedico' => 'required',
            'IdCuenta' => 'required',
            'IdPuntoCarga' => 'required',
            'Detalles' => 'required|array|min:1',
            'Detalles.*.IdItem' => 'required',
            'Detalles.*.IdDiagnostico' => 'required',
            'Detalles.*.Cantidad' => 'required|integer|gt:0',
            'Detalles.*.IdVia' => 'required|integer',
            'Detalles.*.IdDosis' => 'required|integer',
            'Detalles.*.IdFrecuencia' => 'required|integer',
            'Detalles.*.Observaciones' => 'required',
            'Detalles.*.IdEstadoDetalle' => 'required|integer',

            // (new)
            'DosisUnitaria' => 'required|numeric|gt:0',
            'UnidadMedida' => 'required',
            'DuracionTratamiento' => 'required',
        ];
        return $rules;
    }
}
