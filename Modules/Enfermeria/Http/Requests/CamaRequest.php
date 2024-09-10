<?php

namespace Modules\Enfermeria\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CamaRequest extends FormRequest
{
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

    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    public static function store()
    {
        return [
            "Codigo"                    => 'required',
            "IdServicioPropietario"     => "required",
            "IdServicioUbicacionActual" => "required",
            "IdTiposCama"               => "required",
            "IdCondicionOcupacion"      => "nullable",
            "IdEstadoCama"              => "required",
            // "CodigoFisico"              => "required",
            // "EsVirtual"                 => "required",
            "IdPaciente"                => "nullable",
            "X"                         => "nullable",
            "Y"                         => "nullable",
        ];
    }

    public static function update()
    {
        return [
            "Codigo"                    => 'required',
            "IdServicioPropietario"     => "required",
            "IdServicioUbicacionActual" => "required",
            "IdServicioNuevo"           => "nullable",
            "IdTiposCama"               => "required",
            "IdCondicionOcupacion"      => "nullable",
            "IdEstadoCama"              => "required",
            // "CodigoFisico"              => "required",
            // "EsVirtual"                 => "required",
            "IdPaciente"                => "nullable",
            "X"                         => "nullable",
            "Y"                         => "nullable",
        ];
    }

    public static function destroy()
    {
        return [
            "IdCama"                    => "required"
        ];
    }

    public static function atributos()
    {
        return [
            "Codigo"                    => 'código',
            "IdServicioPropietario"     => "servicio propietario",
            "IdServicioUbicacionActual" => "ubicación actual",
            "IdTiposCama"               => "tipo de cama",
            "IdCondicionOcupacion"      => "condición de ocupación",
            "IdEstadoCama"              => "estado de cama",
            // "CodigoFisico"              => "código físico",
            // "EsVirtual"                 => "es virtual",
            "IdPaciente"                => "id de paciente",
            "X"                         => "x",
            "Y"                         => "y",
        ];
    }
}
