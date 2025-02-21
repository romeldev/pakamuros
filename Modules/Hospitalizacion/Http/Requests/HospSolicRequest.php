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
            "AtencionId" => "required|unique:hosp_solicitudes,atencion_id,".$this->request->get('id').',id',
            "PacienteId" => "required",
            "EspecialistaId" => "nullable",
            "ServicioId" => "required",
            "TipoEdadId" => "required",
            "Edad" => "required",
            "FechaHospitalizacion" => "required",
            "HoraHospitalizacion" => "required",
            "FechaEstimadaQx" => "nullable",
            "Apoderado" => "required",
            "TelefonoApoderado" => "required",
            "ServDestId" => "required",
            "Observacion" => "nullable",
            "Diagnosticos" => "required|array",
            "Diagnosticos.*.IdDiagnostico" => "required",
        ];
    }

    public function attributes()
    {
        return [
            "AtencionId" => "Atención",
            "PacienteId" => "Paciente",
            "EspecialistaId" => "Especialista",
            "ServicioId" => "Servicio Origen",
            "TipoEdadId" => "Tipo de edad",
            "Edad" => "Edad",
            "FechaHospitalizacion" => "Fecha de hospitalización",
            "HoraHospitalizacion" => "Hora de hospitalización",
            "FechaEstimadaQx" => "Fecha estimada de cirugía",
            "Apoderado" => "Apoderado",
            "TelefonoApoderado" => "Teléfono del apoderado",
            "ServDestId" => "Servicio Destino",
            "Observacion" => "Observación",
            "Diagnosticos" => "Diagnósticos",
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
