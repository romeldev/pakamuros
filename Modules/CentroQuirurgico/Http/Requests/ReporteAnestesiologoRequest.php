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
            'IdSolicitudSop' => 'required|integer',
            
            'FechaInicioAnestesia' => 'required|date',
            'FechaFinAnestesia' => 'required|date',
            'FechaInicioCirugia' => 'required|date',
            'FechaFinCirugia' => 'required|date',

            'UltimoAnestEnSala' => 'required|boolean',
            'IdUltimoAnestesiologo' => 'required|integer',
            'IdTipoAnestesiaAplicada' => 'required|integer',
            // 'OtraAnestesiaAplicada' => 'required',
            'Grafica' => 'nullable',
            'Balance' => 'required',
            'IdTipoRecuentoGasa' => 'required|integer',
            'Induccion' => 'required',
            'Mantenimiento' => 'required',
            'RecuperacionPostAnestesica' => 'required',
            'CondicionAbandonarSop' => 'required',
            'Indicaciones' => 'required',
            'IdDestinoPaciente' => 'required|integer',

            'DiagnosticosPostSop' => 'required|array|min:1',
            'CirugiasRealizadas' => 'required|array|min:1',

            'Drenajes' => 'required|array|min:1',
            'Drenajes.*.IdTipoDrenaje' => 'required|integer',
            'Drenajes.*.Cantidad' => 'required|integer|gt:0',
        ];

        if($this->IdTipoRecuentoGasa == 2) {
            $rules['RecuentoGasasObservacion'] = 'required';
        }

        if($this->IdDestinoPaciente == 4) {
            $rules['IdServicioDestino'] = 'required|integer';
        }

        if($this->IdDestinoPaciente == 5) {
            $rules['OtroDestinoPaciente'] = 'required';
        }

        return $rules;
    }
}
