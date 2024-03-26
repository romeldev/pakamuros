<?php

namespace Modules\CentroQuirurgico\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProgramacionRequest extends FormRequest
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
            'Atencion.IdAtencion' => 'required',
            'SolicitudSop.IdSolicitudSop' => 'required',

            'FechaProg' => 'required',

            'IdEspecialidad' => 'required',
            'IdTipoAnestesia' => 'required',
            'IdSala' => 'required',
            'TiempoHoras' => ['required', 'regex:/^(0[0-9]|1[0-9]|2[0-3]):[0-5][0-9]$/'],

            'Diagnosticos' => 'required|array|min:1',
            'Diagnosticos.*.IdDiagnostico' => 'required',

            'Procedimientos' => 'required|array|min:1',
            'Procedimientos.*.IdProducto' => 'required',
            'Procedimientos.*.Tipo' => 'required',
            'Procedimientos.*.IdDiagnostico' => 'required',

            'Cirujanos' => 'required|array|min:1',
            'Cirujanos.*.IdEmpleado' => 'required',

            'Anestesiologos' => 'required|array|min:1',
            'Anestesiologos.*.IdEmpleado' => 'required',
        ];
        
        return $rules;
    }
}
