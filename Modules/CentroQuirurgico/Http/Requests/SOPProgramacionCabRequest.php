<?php

namespace Modules\CentroQuirurgico\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SOPProgramacionCabRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        $fecha = $this->request->get('fecha');
        $method = $this->method();
        $fecha_val = "required|date|unique:cqx_sop_programaciones_cab,fecha";
        if ($method == 'PUT') {
            $fecha_val .= ",$fecha,fecha";
        }
        return [
            "fecha"                 => $fecha_val,
            "turnos.*.empleado_id"  => "required",
            "turnos.*.turno_id"   => "required",
        ];
    }

    public function attributes()
    {
        $attr = [
            "fecha" => "fecha"
        ];
        $turnos = (array)$this->request->get('turnos');
        foreach ($turnos as $key => $value) {
            $attr["turnos.$key.empleado_id"] = "medico";
            $attr["turnos.$key.turno_id"]  = "turno";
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
