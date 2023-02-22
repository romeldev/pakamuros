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
            'IdEvolucion'=> 'required|integer',
            'IdAtencion'=> 'required|integer',
            'FechaSolicitud'=> 'nullable|date',
            'IdPaciente'=> 'required|integer',
            'IdServicio'=> 'required|integer',
            'IdEspecialidadSolicitante'=> 'required|integer',
            'IdMedicoSolicitante'=> 'required|integer',
            'IdEspecialidadSolicitada'=> 'required|integer',
            'Resumen'=> 'required|string',
            'IdMotivoInterconsulta'=> 'required|integer',
            'Diagnosticos'=> 'required|array|min:1',
            'Diagnosticos.*.IdDiagnostico'=> 'required|integer',
            'Diagnosticos.*.Tipo'=> 'required|integer|in:1,2',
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
