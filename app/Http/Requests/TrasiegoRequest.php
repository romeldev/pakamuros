<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class TrasiegoRequest extends FormRequest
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
            //
        ];
    }

    public static function rulesStore()
    {
        return [
            'id_contenedor' => 'required',
            'cantidad_m3' => 'required',
            'cantidad_litros' => 'required',
        ];
    }

    public static function attributesTrasiego()
    {
        return [
            "id_contenedor" => "contenedor",
            "fecha" => "fecha",
            "hora" => "hora",
            "cantidad_m3" => "cantidad en m3",
            "cantidad_litros" => "cantidad en litros",
            "estado" => "estado"
        ];
    }
}
