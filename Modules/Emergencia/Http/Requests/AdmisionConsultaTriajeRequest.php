<?php

namespace Modules\Emergencia\Http\Requests;

use Carbon\Carbon;
use Illuminate\Foundation\Http\FormRequest;
use Modules\Emergencia\Models\Triaje;

class AdmisionConsultaTriajeRequest extends FormRequest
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
        $Tipo = Triaje::TIPO_PREADMIN;
        $IdTipoServicio = Triaje::TIPO_SERVICIO_EM;
        $rules = [
            'IdTriaje' => "required|integer|exists:em_triajes,IdTriaje,Tipo,$Tipo,IdTipoServicio,$IdTipoServicio",
        ];
        return $rules;
    }

    public function messages()
    {
        return [
            'IdTriaje.required' => 'Ingrese el triaje',
            'IdTriaje.exists' => 'El triaje es invalido',
            'IdTriaje.integer' => 'Ingrese un numero',
        ];
    }

    public function withValidator($validator)
    {
        if( !$validator->fails() ) {
            $validator->after(function ($validator) {
                if( $errors = $this->validarTriaje() ){
                    foreach($errors as $key => $message) $validator->errors()->add('IdTriaje', $message);
                }
            });
        }
    }

    public function validarTriaje()
    {
        $errors = null;
        $triaje = Triaje::find($this->IdTriaje);

        if($triaje->IdAtencion){
            $errors[] = 'Triaje usado';
        }

        // if( !now()->isSameDay($triaje->created_at) ){
        //     $errors[] = 'Triaje vencido';
        // }
        return $errors;
    }
}
