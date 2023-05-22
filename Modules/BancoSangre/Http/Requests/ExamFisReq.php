<?php

namespace Modules\BancoSangre\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ExamFisReq extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            "peso" => "required|numeric",
            "talla" => "required|numeric",
            "presion_diastolica" => "required|numeric",
            "presion_sistolica" => "required|numeric",
            "frec_cardiaca" => "required|numeric",
            "temperatura" => "required|numeric",
            "acces_venoso_id" => "required",
            "especialista_id" => "required",
            "estadoexamenfisico_id" => "required",
            "solicitud_id" => "required"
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
