<?php

namespace Modules\CentroQuirurgico\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SolicSalaOpeRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            "usuario_id"        => "nullable",
            "atencion_id"       => "required",
            "paciente_id"       => "required",
            "especialista_id"   => "required",
            "asistentes_ids"    => "required|array|min:1",
            "servicio_id"       => "required",
            "tipo_edad_id"      => "required",
            "edad"              => "required",
            "solicitud_hosp_id" => "nullable",
            "IdSiaSis"          => "nullable",
            "es_emergencia"     => "nullable",
            "tiempo_operatorio" => "required",
            "fecha_estimada_qx" => "required",
            "hemoglobina"       => "nullable",
            "grupo_sanguineo"   => "nullable",
            "observacion"       => "nullable",
            "diagnosticos"      => "required|array|min:1",
            "diagnosticos.*.IdDiagnostico"      => "required",
            "intervenciones"                    => "required|array|min:1",
            "intervenciones.*.IdProducto"       => "required",
            "intervenciones.*.CodigoCIE10"      => "required",
            "intervenciones.*.tipo"             => "required",
            "tratamientos_alt.*.IdProducto"     => "required",
            "tratamientos_alt.*.CodigoCIE10"    => "required",
            "tratamientos_alt.*.tipo"           => "required",
            "comorbilidades.*.IdDiagnostico"     => "required",
        ];
    }

    public function attributes()
    {
        $attr = [
            "asistente_id" => "asistente"
        ];
        $intervenciones = (array)$this->request->get('intervenciones');
        foreach ($intervenciones as $key => $value) {
            $attr["intervenciones.$key.CodigoCIE10"] = "CIE10";
            $attr["intervenciones.$key.tipo"] = "tipo";
            $attr["intervenciones.$key.IdProducto"] = "intervencion";
        }

        $tratamientos_alt = (array)$this->request->get('tratamientos_alt');
        foreach ($tratamientos_alt as $key => $value) {
            $attr["tratamientos_alt.$key.CodigoCIE10"] = "CIE10";
            $attr["tratamientos_alt.$key.tipo"] = "tipo";
            $attr["tratamientos_alt.$key.IdProducto"] = "tratamiento";
        }
        $diagnosticos = (array)$this->request->get('diagnosticos');
        foreach ($diagnosticos as $key => $value) {
            $attr["diagnosticos.$key.IdDiagnostico"] = "diagnostico";
        }

        $comorbilidades = (array)$this->request->get('comorbilidades');
        foreach ($comorbilidades as $key => $value) {
            $attr["comorbilidades.$key.IdDiagnostico"] = "comorbilidad";
        }

        return $attr;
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
