<?php

namespace Modules\Emergencia\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SolicitudProcedimientoRequest extends FormRequest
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
            'IdCuenta' => 'required',
            'detalles' => 'required|array|min:1',
        ];

        $rules["detalles.*.IdProducto"] = [ 'required' ];
        $rules["detalles.*.Cantidad"] = [ 'required', 'integer', 'gt:0' ];

        return $rules;
    }
}
