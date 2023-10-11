<?php

namespace Modules\Common\Http\Requests;

use App\Rules\MedicoPerteneceAEspecialidad;
use App\SIGH\Models\Common\MedicoEspecialidad;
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
            'IdMedicoSolicitado'=> ['required', 'integer', new MedicoPerteneceAEspecialidad($this->IdEspecialidadSolicitada) ],
            'IdTipoInterconsulta'=> 'required|integer',
            'Estado'=> 'required|integer',

            'Hallazgos'=> 'required',
            'Sugerencias'=> 'required',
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
