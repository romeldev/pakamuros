<?php

namespace Modules\ArchivoClinico\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class MovimientoHCRequest extends FormRequest
{

    public function rules()
    {
        return [
            'IdMotivo' => 'required',
            'IdEmpleadoTransporte' => 'required',
            'IdEmpleadoRecepcion' => 'required',
            'Historias' => 'required|array',

        ];
    }

    public function authorize()
    {
        return true;
    }
}
