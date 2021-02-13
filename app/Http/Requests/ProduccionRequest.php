<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProduccionRequest extends FormRequest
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
        return [
            'lote',
            'fecha',
            'hora',
            'id_contenedor',
            'responsable_planta',
            'quimico_responsable',
            'cantidad_llenado',
            'estado'
        ];
    }

    public static function rulesStore()
    {
        return [
            'lote' => 'nullable',
            'fecha' => 'nullable',
            'hora' => 'nullable',
            'id_contenedor' => 'required',
            'responsable_planta' => 'required',
            'quimico_responsable' => 'required',
        ];
    }

    public static function rulesUpdate()
    {
        return [
            //
        ];
    }

    public static function attributesProduccion()
    {
        return [
            'lote' => 'lote',
            'fecha' => 'fecha',
            'hora' => 'hora',
            'id_contenedor' => 'contenedor',
            'responsable_planta' => 'responsable de planta',
            'quimico_responsable' => 'químico farmaceútico responsable',
            'cantidad_llenado' => 'cantidad de llenado en m3',
            'estado' => 'estado'
        ];
    }
}
