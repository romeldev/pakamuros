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
            "SolicitudId" => "required",
            "Peso" => "required|numeric",
            "Talla" => "required|numeric",
            "PresionDiastolica" => "required|numeric",
            "PresionSistolica" => "required|numeric",
            "FrecCardiaca" => "required|numeric",
            "Temperatura" => "required|numeric",
            "AccesVenosoId" => "required",
            "EspecialistaId" => "required",
            "EstadoExamenFisicoId" => "required",
            "Observacion" => "nullable",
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
