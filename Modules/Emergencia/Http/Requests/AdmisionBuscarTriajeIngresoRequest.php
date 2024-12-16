<?php

namespace Modules\Emergencia\Http\Requests;

use App\SIGH\Models\Common\Atencion;
use App\SIGH\Models\Maestra\EstadoAtencion;
use Illuminate\Foundation\Http\FormRequest;
use Modules\Emergencia\Models\Triaje;

class AdmisionBuscarTriajeIngresoRequest extends FormRequest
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
            'IdTriaje' => "required|integer|exists:em_triajes,IdTriaje",
        ];
        return $rules;
    }

    public function messages()
    {
        return [
            'IdTriaje.required' => 'Ingrese el codigo de triaje',
            'IdTriaje.exists' => 'El código de triaje no existe',
            'IdTriaje.integer' => 'El código debe ser un número',
        ];
    }

    public function withValidator($validator)
    {
        if( !$validator->fails() ) {
            $validator->after(function ($validator) {

                // todo: validar que el triaje no se "atencion directa"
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

        if( $triaje->TipoAtencion==Triaje::TA_ALTA_DIRECTA ) {
            $errors[] = 'El triaje no ha sido admitido (NO EMERGENCIA)';
        }

        // if($triaje->IdAtencion){
        //     $errors[] = 'Triaje usado';
        // }

        $used = Atencion::where('IdTriajeIngreso', $this->IdTriaje)
            ->where('idEstadoAtencion', '<>', EstadoAtencion::ANULADO)->exists();

        if($used) {
            $errors[] = 'La triaje de ingreso ya fue admitido.';
            return $errors;
        }

        return $errors;
    }
}
