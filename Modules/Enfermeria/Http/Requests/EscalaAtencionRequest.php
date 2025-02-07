<?php

namespace Modules\Enfermeria\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class EscalaAtencionRequest extends FormRequest
{
    /**
     * Determina si el usuario tiene autorización
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     *  Reglas de validación que se aplicaran al request
     * @return array
     */
    public function rules()
    {
        $escala = $this->route('escaladetalle') ? $this->route('escaladetalle') : null;

        $rules = [

            'IdAtencion' => 'required|integer',
            'IdEscala' => 'required|integer',
            'IdUsuario' => 'nullable|integer',
            'FechaRegistro' => 'nullable',
            'Subescalas' => 'required|array',
            'Subescalas.*.Comentario' => 'nullable|string',
            'Subescalas.*.Puntaje' => 'required|integer',
            'Subescalas.*.Campos' => 'required|array',
            'Subescalas.*.Campos.*' => 'required|integer',
        ];

        return $rules;
    }
}
