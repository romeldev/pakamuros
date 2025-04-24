<?php

namespace Modules\CentroQuirurgico\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ReporteAnestesiologoRequest extends FormRequest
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
            'IdProgramacion' => 'required|integer',
            
            // 'InicioAnestesia' => 'required|date',
            // 'FinAnestesia' => 'required|date|after:InicioAnestesia',
            // 'InicioCirugia' => 'required|date|afterOrEqual:FinAnestesia',
            // 'FinCirugia' => 'required|date|after:InicioCirugia',

       //     'UltimoAnestEnSala' => 'required|boolean',
           /*  'IdUltimoAnestesiologo' => 'required|integer', */
          /*   'IdTipoAnestesiaAplicada' => 'required|integer', */
          //  'OtraAnestesiaAplicada' => 'nullable',
            
            // 'Induccion' => 'required',
            // 'Mantenimiento' => 'required',
            // 'RecuperacionPostAnestesica' => 'required',
            // 'CondicionAbandonarSop' => 'required',
            // 'Indicaciones' => 'required',
            // 'IdDestinoPaciente' => 'required|integer',

            'Grafica' => 'nullable',
          /*   'Balance' => 'integer', */
        ];

        // if($this->IdTipoRecuentoGasa == 2) {
        //     $rules['RecuentoGasasObservacion'] = 'required';
        // }

        // if($this->IdDestinoPaciente == 4) {
        //     $rules['IdServicioDestino'] = 'required|integer';
        // }

        // if($this->IdDestinoPaciente == 5) {
        //     $rules['OtroDestinoPaciente'] = 'required';
        // }

        return $rules;
    }
}
