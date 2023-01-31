<?php

namespace Modules\Emergencia\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class InterconsultaRespuestaRequest extends FormRequest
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
            'FechaRespuesta'=> 'nullable|date',
            'IdInterconsulta'=> 'required|integer',
            'IdMedicoSolicitado'=> 'required|integer',
            'IdTipoInterconsulta'=> 'required|integer',

            'Hallazgos'=> 'required',
            'Sugerencias'=> 'required',
            'diagnosticos'=> 'required|array|min:1',
            'diagnosticos.*.IdDiagnostico'=> 'required|integer',
            'diagnosticos.*.IdSubclasificacionDx'=> 'required|integer',
            'diagnosticos.*.Tipo'=> 'required|integer|in:1,2',
        ];

        return $rules;
    }

    public function withValidator($validator)
    {
        if( !$validator->fails() ) {
            $validator->after(function ($validator) {
                if($this->IdEspecialidadSolicitante==$this->IdEspecialidadSolicitada){
                    $validator->errors()->add('IdEspecialidadSolicitada', 'La especialidad solicitada no puede ser igual a la especialidad solicitante');
                }
            });
        }
    }
}
