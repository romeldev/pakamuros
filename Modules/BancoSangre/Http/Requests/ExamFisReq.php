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
            "peso" => "required|number",
            "talla" => "required|number",
            "presion" => "required|number",
            "frec_cardiaca" => "required|number",
            "temperatura" => "required|number",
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
