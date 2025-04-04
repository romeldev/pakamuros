<?php

namespace Modules\CentroQuirurgico\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ReporteChequeoPreSopRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        $rules = [
            'IdProgramacion' => 'required',
            // 'FechaRegistro' => 'required|date',
            // 'DiagnosticosPreSop' => 'required|array|min:1',
            // 'CirugiasPropuestas' => 'required|array|min:1',
            // 'Paciente.IdPaciente' => 'required',
            'Items' => 'required|array|min:1',
            'Items.*.Descripcion' => 'required',
            'Items.*.Respuesta' => 'required',
            'Items.*.Original' => 'required|boolean',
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
