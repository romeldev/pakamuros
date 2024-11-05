<?php

namespace Modules\Common\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class EstadoComprobanteRequest extends FormRequest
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
        $id = ($model = $this->route('estadocomprobante'))? $model->IdEstadoComprobante: 'NULL';

        $rules = [

            'Descripcion' => 'required|unique:sigh.CajaEstadosComprobante,Descripcion,' . $id.',IdEstadoComprobante',

        ];

        return $rules;
    }
}
