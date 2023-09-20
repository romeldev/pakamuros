<?php

namespace Modules\Common\Http\Requests;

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
            'IdCuenta' => 'required:integer',
            'IdProducto' => 'required:integer',
            'Cantidad' => 'required|integer|gt:0',
            'IdDiagnostico' => 'required:integer',
        ];
        return $rules;
    }
}
