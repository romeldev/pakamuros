<?php

namespace Modules\Common\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ConsentimientoRequest extends FormRequest
{
    public function rules()
    {
        return [
            //
            'id' => 'nullable|integer',
            'observaciones'=> 'required|string',
            'estado' => 'nullable|integer',
            'img_huellaPaciente'=> 'nullable|string',
            'img_huellaEmpleado'=> 'nullable|string',
            'img_huellaTestigo'=> 'nullable|string',
            'fecha_registro' => 'nullable|date_format:Y-m-d',
            'paciente_id' => 'nullable|integer',
            'empleado_id' => 'nullable|integer',
            'testigo_id' => 'nullable|string',
            'idCuentaAtencion' => 'nullable|integer',
            'NombresAcompanante' => 'nullable|string',
            'IdTipoAcompanante' => 'nullable|integer'
        ];
    }


}
