<?php

namespace Modules\Rehabilitacion\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SesionTerapiaSVRequest extends FormRequest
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
            'IdOrdenTerapia' => 'required|integer',
            'IdAtencion' => 'required|integer',
            'FechaEjecucion' => 'required|date',
        ];

        if(!$this->Cancelado){
            // $rules['PresionSistolica'] = 'required|numeric|gt:0';
            // $rules['PresionDiastolica'] = 'required|numeric|gt:0';
            $rules['Temp'] = 'required|numeric|gt:0';
            $rules['Peso'] = 'required|numeric|gt:0';
            $rules['Talla'] = 'required|numeric|gt:0';
            $rules['Pulso'] = 'required|numeric|gt:0';
            $rules['Sato2'] = 'required|numeric|gt:0';
            $rules['Fc'] = 'required|numeric|gt:0';
            $rules['Fr'] = 'required|numeric|gt:0';

            $rules['Presion'] = 'nullable|regex:/^\d{1,3}\/\d{1,3}$/';
        }

        if($this->Cancelado) {
            $rules['MotivoAusencia'] = 'required';
        }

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
