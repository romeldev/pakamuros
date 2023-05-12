<?php

namespace Modules\Hospitalizacion\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class HospSolicRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            "atencion_id" => "required|unique:hosp_solicitudes,atencion_id,".$this->request->get('id').',id',
            "paciente_id" => "required",
            "especialista_id" => "nullable",
            "servicio_id" => "required",
            "tipo_edad_id" => "required",
            "edad" => "required",
            "fecha_hospitalizacion" => "required",
            "hora_hospitalizacion" => "required",
            "fecha_estimada_qx" => "required",
            "apoderado" => "required",
            "telefono_apoderado" => "required",
            "diagnosticos" => "required",
            "serv_dest_id" => "nullable",
            "observacion" => "nullable",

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
