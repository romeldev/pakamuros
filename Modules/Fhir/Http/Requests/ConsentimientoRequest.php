<?php

namespace Modules\Fhir\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ConsentimientoRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'Fecha' => 'required|date|after_or_equal:today',
            'IdPaciente' => 'required|integer',
            'IdAtencion' => 'required|integer',
            'TipoAutorizante' => 'required|string',
            'IdTipoDocumento' => 'required|integer',
            'NroDocumento' => 'required|string|min:8|max:20',
            'Observaciones' => 'nullable|string|max:1000',
            'Nombres' => 'required|string|max:255',
            'Apellidos' => 'required|string|max:255',
            'Respuesta' => 'required|string',
            'Huella' => 'required_if:Respuesta,SI',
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
