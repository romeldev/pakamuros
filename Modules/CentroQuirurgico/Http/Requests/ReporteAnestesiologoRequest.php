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
            'UltimoAnestEnSala' => 'required|boolean',
            'IdUltimoAnestesiologo' => 'required|integer',
            'IdTipoAnestesiaAplicada' => 'required|integer',
            'Grafica' => 'required',
            // 'Balance' => 'required',
            'IdTipoRecuentoGasa' => 'required|integer',
            'IdDrenajes' => 'required|array|min:1',
            'Induccion' => 'required',
            'Mantenimiento' => 'required',
            'RecuperacionPostAnestesica' => 'required',
            'CondicionAbandonarSop' => 'required',
            'Indicaciones' => 'required',
            'IdDestinoPaciente' => 'required|integer',

            'DiagnosticosPostSop' => 'required|array|min:1',
            'CirugiasRealizadas' => 'required|array|min:1',
        ];

        if($this->IdTipoRecuentoGasa == 2) {
            $rules['RecuentoGasasObservacion'] = 'required';
        }

        if(is_array($this->IdDrenajes) && in_array(1, $this->IdDrenajes)) {
            $rules['NroDrenajeTabular'] = 'required|integer';
        }

        if(is_array($this->IdDrenajes) && in_array(4, $this->IdDrenajes)) {
            $rules['OtrosDrenajes'] = 'required';
        }

        if($this->IdDestinoPaciente == 5) {
            $rules['OtroDestinoPaciente'] = 'required';
        }

        return $rules;
    }
}
