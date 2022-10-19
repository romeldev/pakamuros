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
            'tipo' => 'required',
            'presion' => 'required',
            'temp' => 'required',
            'peso' => 'required',
            'talla' => 'required',
            'pulso' => 'required',
            // 'sato2' => 'required',
            // 'fc' => 'required',
            // 'fr' => 'required',

            'anamnesis.motivo_consulta' => 'required',
            'anamnesis.tiempo_enfermedad' => 'required',
            'anamnesis.relato' => 'required',
            'anamnesis.antecedentes' => 'required',
            // 'anamnesis.ef_general' => 'required',
            // 'anamnesis.ef_respiratorio' => 'required',
            // 'anamnesis.ef_ardiovascular' => 'required',
            // 'anamnesis.ef_abdomen' => 'required',
            // 'anamnesis.ef_neurologico' => 'required',
            // 'anamnesis.ef_genitorurinario' => 'required',
            // 'anamnesis.ef_locomotor' => 'required',
            // 'ef_otros' => 'required',
            // 'evolucion' => 'required',

            'tipo_servicio_id' => 'required',
            'empleado_id' => 'required',
            'servicio_id' => 'required',
            // 'atencion_id' => 'required',
            // 'visita_id' => 'required',

            'servicio_id_envio' => 'required',
            'origen_id' => 'required',
            'gravedad_id' => 'required',
            'edad' => 'required|integer|gte:0',
            'tipo_edad_id' => 'required',
            'sexo_id' => 'required',

            'paciente_id' => 'required_if:paciente_nuevo,false',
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
