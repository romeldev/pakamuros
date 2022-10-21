<?php

namespace Modules\Emergencia\Http\Requests;

use App\SIGH\SIGHCommon\Atencion;
use App\SIGH\SIGHCommon\Diagnostico;
use App\SIGH\SIGHCommon\Servicio;
use Carbon\Carbon;
use Illuminate\Foundation\Http\FormRequest;

class EstanciaReceiveRequest extends FormRequest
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
            'IdAtencion' => 'required',
            // 'IdMedicoOrdenaOrigen' => 'required',
            'IdMedicoOrdena' => 'required',
            'IdServicio' => 'required',
            // 'IdDiagnostico' => 'required',
            'FechaHoraRecepcion' => ['required', 'date_format:Y-m-d\TH:i', "before_or_equal:now" ],
        ];

        if($this->IdServicio) {
            $servicio = Servicio::find($this->IdServicio);
            if($servicio->EsObservacionEmergencia) $rules['IdCama'] = ['required'];
        }
        return $rules;
    }

    public function withValidator($validator)
    {
        if( !$validator->fails() ) {
            $validator->after(function ($validator) {
                // if( $errors = $this->validarCamaDisponible() ){
                //     foreach($errors as $key => $message) $validator->errors()->add($key, $message);
                // }
            });
        }
    }

    public function validarCamaDisponible()
    {
        $errors = null;
        $servicio = Servicio::find($this->IdServicio);

        if($servicio->EsObservacionEmergencia){
            // TODO validar que la cama este disponible (auque ya se hace en el frontend)
            $errors['IdCama'] = 'Ingrese la cama de recepcion';
        }
        return $errors;
    }
}
