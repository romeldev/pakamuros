<?php

namespace Modules\Enfermeria\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class EscalaCampoDetalleRequest extends FormRequest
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

            'IdEscalaAtencionDetalle' => 'required|integer',
            'IdCampo' => 'required|integer',
            'IdValorCampo' => 'required|integer',
        ];

        return $rules;
    }
}
