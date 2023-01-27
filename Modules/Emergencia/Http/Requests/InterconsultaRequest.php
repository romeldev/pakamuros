<?php

namespace Modules\Emergencia\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class InterconsultaRequest extends FormRequest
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
            'IdAtencion'=> 'required|integer',
            'IdPaciente'=> 'required|integer',
            'IdServicioS'=> 'required|integer',
            'IdEspecialidadS'=> 'required|integer',
            'IdMedicoS'=> 'required|integer',
            'IdEspecialidadR'=> 'required|integer',
            'ResumenS'=> 'required|string',
            'IdInterconsultaMotivo'=> 'required|integer',
            'diagnosticos'=> 'required|array|min:1',
            'diagnosticos.*.IdDiagnostico'=> 'required|integer',
            'diagnosticos.*.IdSubclasificacionDx'=> 'required|integer',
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
