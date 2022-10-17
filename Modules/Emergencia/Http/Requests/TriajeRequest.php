<?php

namespace Modules\Emergencia\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class TriajeRequest extends FormRequest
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
            'sv_presion' => 'required',
            'sv_temp' => 'required',
            'sv_peso' => 'required',
            'sv_talla' => 'required',
            'sv_pulso' => 'required',
            'sv_sato2' => 'required',
            'sv_fc' => 'required',
            'sv_fr' => 'required',

            'tipo' => 'requierd',
            'motivo_consulta' => 'requierd',
            'tiempo_enfermedad' => 'requierd',
            'relato' => 'requierd',
            'antecedentes' => 'requierd',
            'ef_general' => 'requierd',
            'ef_respiratorio' => 'requierd',
            'ef_ardiovascular' => 'requierd',
            'ef_abdomen' => 'requierd',
            'ef_neurologico' => 'requierd',
            'ef_genitorurinario' => 'requierd',
            'ef_locomotor' => 'requierd',
            // 'ef_otros' => 'requierd',
            // 'evolucion' => 'requierd',

            'tipo_servicio_id' => 'required',
            'empleado_id' => 'required',
            'medico_id' => 'required',

            'servicio_id' => 'required',
            'atencion_id',
            'visita_id',
        ];
        return $rules;
    }

    public function withValidator($validator)
    {
        if( !$validator->fails() ) {
            $validator->after(function ($validator) {
                // if( $errors = $this->validarAlgo($atencion, $servicio) ){
                //     foreach($errors as $key => $message) $validator->errors()->add($key, $message);
                // }
            });
        }
    }

    public function validarAlgo(Atencion $atencion, Servicio $servicio)
    {
        $errors = null;

        return $errors;
    }
}
