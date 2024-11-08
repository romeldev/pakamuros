<?php

namespace Modules\Soporte\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PrinterRequest extends FormRequest
{
    public function rules()
    {
        return [
            'Nombre' => 'required',
            'Conexion' => 'required',
            'TipoConexion' => 'nullable',
            'Ancho' => 'nullable',
            'Puntos' => 'nullable',
        ];
    }
}
