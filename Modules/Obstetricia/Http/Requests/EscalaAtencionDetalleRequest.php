<?php

namespace Modules\Enfermeria\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class EscalaAtencionDetalleRequest extends FormRequest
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
        $escala = ($model = $this->route('escaladetalle'))? $model->IdEscalaAtencionDetalle: 'NULL';

        $rules = [

            'IdEscalaAtencion' => 'required|integer',
            'IdSubescala' => 'required|integer',
            'Comentario' => 'nullable|string',
            'Puntaje' => 'required|integer',
        ];

        return $rules;
    }
}
