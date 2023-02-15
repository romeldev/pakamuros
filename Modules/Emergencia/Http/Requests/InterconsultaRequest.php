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
            'FechaSolicitud'=> 'nullable|date',
            'IdAtencion'=> 'required|integer',
            'IdPaciente'=> 'required|integer',
            'IdServicio'=> 'required|integer',
            'IdEspecialidadSolicitante'=> 'required|integer',
            'IdMedicoSolicitante'=> 'required|integer',
            'IdEspecialidadSolicitada'=> 'required|integer',
            'Resumen'=> 'required|string',
            'IdMotivoInterconsulta'=> 'required|integer',
            'diagnosticos'=> 'required|array|min:1',
            'diagnosticos.*.IdDiagnostico'=> 'required|integer',
            // 'diagnosticos.*.IdSubclasificacionDx'=> 'required|integer',
            'diagnosticos.*.Tipo'=> 'required|integer|in:1,2',

            'IdEvolucion'=> 'required|integer',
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
