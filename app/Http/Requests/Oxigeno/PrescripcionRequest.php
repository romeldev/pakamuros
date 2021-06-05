<?php

namespace App\Http\Requests\Oxigeno;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

class PrescripcionRequest extends FormRequest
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
    public static function rulesStore()
    {
        return [
            'id'                    => ['nullable'],
            'id_empleado_apertura'  => ['required', 'numeric'],
            'id_empleado_prescribe' => ['required'],
            'id_empleado_cierre'    => ['nullable'],
            'receta'                => ['required'],
            'id_atencion'           => ['required', 'numeric', 'unique:ox_prescripciones,id_atencion'],
            'id_paciente'           => ['required', 'numeric'],
            'lote'                  => ['nullable'],
            'cantidad'              => ['required', 'numeric'],
            'fecha_apertura'        => ['required', 'date'],
            'hora_apertura'         => ['required'],
            'fecha_cierre'          => ['nullable'],
            'hora_cierre'           => ['nullable'],
            'estado'                => ['nullable'],
        ];
    }
    public static function rulesUpdate()
    {
        return [
            'id'                    => ['nullable'],
            'id_empleado_apertura'  => ['required', 'numeric'],
            'id_empleado_prescribe' => ['required'],
            'id_empleado_cierre'    => ['nullable'],
            'receta'                => ['required'],
            'id_atencion'           => ['required', 'numeric'],
            'id_paciente'           => ['required', 'numeric'],
            'lote'                  => ['nullable'],
            'cantidad'              => ['required', 'numeric'],
            'fecha_apertura'        => ['required', 'date'],
            'hora_apertura'         => ['required'],
            'fecha_cierre'          => ['nullable'],
            'hora_cierre'           => ['nullable'],
            'estado'                => ['nullable'],
        ];
    }

    /**
     * Get the error message for the defined validation rules.
     *
     * @return array
     */
    public static function message()
    {
        return [
            'id_atencion.required'           => "N° de cuenta requerido",
            'id_empleado_prescribe.required' => "El campo prescriptor es obligatorio",
            'id_atencion.unique'             => "N° de cuenta ya registrado",
            'id_paciente.required'           => "Debe seleccionar una atención",
            'cantidad.required'              => "Debe ingresar el oxigeno en L/m",
        ];
    }

    public static function attributesPrescripcion()
    {
        return [
            'id'                    => 'id',
            'id_empleado_apertura'  => 'personal registra',
            'id_empleado_prescribe' => 'prescriptor',
            'id_empleado_cierre'    => 'personal cierra',
            'receta'                => 'N° receta',
            'id_atencion'           => 'N° cuenta',
            'id_paciente'           => 'paciente',
            'lote'                  => 'lote',
            'cantidad'              => 'oxigeno en L/min',
            'fecha_apertura'        => 'fecha',
            'hora_apertura'         => 'hora',
            'fecha_cierre'          => 'fecha',
            'hora_cierre'           => 'hora',
            'estado'                => 'estado',
        ];
    }

    /**
     * Handle a failed validation attempt.
     *
     * @param  \Illuminate\Contracts\Validation\Validator  $validator
     * @return void
     *
     * @throws \Illuminate\Validation\ValidationException
     */

    protected function failedValidation(Validator $validator)
    {
        /**
         * @var array $response Is our response data.
         */
        $response = [
            "success" => false, // Here I added a new field on JSON response.
            "message" => __("Los datos enviados no son válidos."), // Here I used a custom message.
            "errors" => $validator->errors(), // And do not forget to add the common errors.
        ];

        // Finally throw the HttpResponseException.
        throw new HttpResponseException(response()->json($response, 422));
    }
}
