<?php

namespace Modules\BancoSangre\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ExamPreDonReq extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            "solicitud_id" => "required|numeric",
            "tomo_prueba_id" => "required|numeric",
            "valido_prueba_id" => "required|numeric",
            "gruposanguineo_id" => "required|numeric",
            "titulacion" => "required|numeric",
            "score" => "required|numeric",
            "hemoglobina" => "required|numeric",
            "hematocrito" => "required|numeric",
        ];
    }

    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }
}
