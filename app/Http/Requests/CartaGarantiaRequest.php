<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CartaGarantiaRequest extends FormRequest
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
            'monto' => 'required',
            'tipo_acomp' => 'required',
            'nom_acomp' => 'nullable',
            'num_acomp' => 'nullable',
            'manometro' => 'nullable',
            'frasco_humidificador' => 'nullable',
            'flujometro' => 'nullable',
            'carro_portable' => 'nullable',
            'fecha' => 'required|date'
        ];
    }

    public function attributes()
    {
        return [
            'monto' => 'monto',
            'tipo_acomp' => 'tipo de acompañante',
            'nom_acomp' => 'nombre de acompañante',
            'num_acomp' => 'número de acompañante',
            'manometro' => 'manómetro',
            'frasco_humidificador' => 'frasco humidificador',
            'flujometro' => 'flujómetro',
            'carro_portable' => 'carro portable',
            'fecha' => 'fecha'
        ];
    }
}
