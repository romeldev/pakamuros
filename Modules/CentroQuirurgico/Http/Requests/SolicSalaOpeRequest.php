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
            "EspecialistaId"                    => "required",
            "PacienteId"                        => "required",
            "ServicioId"                        => "required",
            "AtencionId"                        => "required",
            "SolicitudHospId"                   => "nullable",
            "TipoEdadId"                        => "required",
            "Edad"                              => "required",
            "IdSiaSis"                          => "nullable",
            "EsEmergencia"                      => "nullable",
            "TiempoOperatorio"                  => "required",
            "FechaEstimadaQx"                   => "required",
            "Hemoglobina"                       => "nullable",
            "GrupoSanguineo"                    => "nullable",
            "FactorRH"                          => "nullable",
            "Observacion"                       => "nullable",
            "ConsecuenciasNoTrat"               => "required",
            "EstadoId"                          => "nullable",
            "Diagnosticos"                      => "required|array|min:1",
            "Diagnosticos.*.IdDiagnostico"      => "required",
            "Comorbilidades.*.IdDiagnostico"    => "required",
            "ComplicacionesIds"                 => "nullable|array",
            "ConsecuenciasIds"                  => "nullable|array",
            "AsistentesIds"                     => "required|array|min:1",
            "TratamientosAlt.*.IdProducto"      => "required",
            "TratamientosAlt.*.CodigoCIE10"     => "required",
            "TratamientosAlt.*.tipo"            => "required",
            "Intervenciones"                    => "required|array|min:1",
            "Intervenciones.*.IdProducto"       => "required",
            "Intervenciones.*.CodigoCIE10"      => "required",
            "Intervenciones.*.tipo"             => "required",
        ];
    }

    public function attributes()
    {
        $attr = [
            "asistente_id" => "asistente"
        ];
        $intervenciones = (array)$this->request->get('Intervenciones');
        foreach ($intervenciones as $key => $value) {
            $attr["Intervenciones.$key.CodigoCIE10"] = "CIE10";
            $attr["Intervenciones.$key.tipo"] = "tipo";
            $attr["Intervenciones.$key.IdProducto"] = "intervencion";
        }

        $tratamientos_alt = (array)$this->request->get('TratamientosAlt');
        foreach ($tratamientos_alt as $key => $value) {
            $attr["TratamientosAlt.$key.CodigoCIE10"] = "CIE10";
            $attr["TratamientosAlt.$key.tipo"] = "tipo";
            $attr["TratamientosAlt.$key.IdProducto"] = "tratamiento";
        }
        $diagnosticos = (array)$this->request->get('Diagnosticos');
        foreach ($diagnosticos as $key => $value) {
            $attr["Diagnosticos.$key.IdDiagnostico"] = "diagnostico";
        }

        $comorbilidades = (array)$this->request->get('Comorbilidades');
        foreach ($comorbilidades as $key => $value) {
            $attr["Comorbilidades.$key.IdDiagnostico"] = "comorbilidad";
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
