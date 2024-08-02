<?php

namespace Modules\Common\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class TipoComprobanteRequest extends FormRequest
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
        $id = ($model = $this->route('tipocomprobante'))? $model->id: 'NULL';

        $rules = [
            'descripcion' => 'required|unique:caja_tipo_comprobante,descripcion,'.$id.',id',

        ];

        return $rules;
    }
}
