<?php

namespace Modules\Enfermeria\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SolicitudInsumoRequest extends FormRequest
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
            'IdAtencion' => 'required|integer',
            'IdEmpleado' => 'required|integer',
            'SecuenciaEstancia' => 'required|integer',
            'Insumos' => 'required|array|min:1',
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
