<?php

namespace Modules\Refcon\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Modules\Refcon\Models\RecibirReferenciaPaciente;

class RecibirReferenciaPacienteRequest extends FormRequest
{   
    public $recibirReferencia = null;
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
            'IdAtencion' => 'required|integer',
            'IdReferencia' => 'required',
            'CodigoRenipressDestino' => 'required',
            'FechaCita' => 'required',
            'Hora' => 'required',
            'Condicion' => 'required',
            'LlegoPaciente' => 'required',
        ];

        return $rules;
    }

    public function withValidator($validator)
    {
        if( !$validator->fails() ) {
            $validator->after(function ($validator) {

                $this->recibirReferencia = RecibirReferenciaPaciente::where('IdAtencion',$this->IdAtencion)->first();
                
                if($this->recibirReferencia) {
                    $validator->errors()->add('IdCuenta', 'La cuenta ya fue registrada');
                }
            });
        }
    }
}
