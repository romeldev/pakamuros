<?php

namespace Modules\CentroQuirurgico\Http\Requests;

use App\Models\Atencion;
use Illuminate\Foundation\Http\FormRequest;
use Modules\CentroQuirurgico\Models\SOPSolicitud;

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
            'Orden' => 'required|integer',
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

    public function withValidator($validator)
    {
        if( !$validator->fails() ) {
            $validator->after(function ($validator) {
                $this->validarPaciente();
                
            });
        }
    }

    public function validarPaciente()
    {
        $atencion = Atencion::find($this->Atencion['IdAtencion']);
        $solicitudSop = SOPSolicitud::find($this->SolicitudSop['IdSolicitudSop']);

        if($atencion->IdPaciente !== $solicitudSop->paciente_id){
            $message = "El paciente de la solicitud no coincide con el paciente de la atención.";
            $this->validator->errors()->add('SolicitudSop.IdSolicitudSop', $message);
        }

        return true;
    }
}
