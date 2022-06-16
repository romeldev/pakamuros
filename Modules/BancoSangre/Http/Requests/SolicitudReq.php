<?php

namespace Modules\BancoSangre\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SolicitudReq extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            "fechaSolicitud" => "required|date",
            "codigoPostulante" => "integer|nullable",
            "tipodonante_id" => "required",
            "id_pacienteGalenhos" => "nullable",
            "postulante.apellidosnombres" => 'required',
            "postulante.edad" => 'required|numeric',
            "postulante.telefono" => 'required|numeric',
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

    public function attributes()
    {
        return [
            'postulante.edad' => 'Edad postulante',
            'postulante.telefono' => 'Telefono postulante',
        ];
    }
}
