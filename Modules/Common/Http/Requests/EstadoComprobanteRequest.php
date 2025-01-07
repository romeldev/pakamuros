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

        if ($this->isMethod('post')) {
            // Validación para creación (método POST)
            return [
                'IdEstadoComprobante' => 'required|integer|unique:sigh.CajaEstadosComprobante,IdEstadoComprobante',
                'Descripcion' => 'required|string|max:40|unique:sigh.CajaEstadosComprobante,Descripcion',
            ];
        }

        if ($this->isMethod('put') || $this->isMethod('patch')) {
            // Validación para actualización (método PUT o PATCH)
            return [
                'Descripcion' => 'required|string|max:40|unique:sigh.CajaEstadosComprobante,Descripcion,' . $id . ',IdEstadoComprobante',
            ];
        }

        return [];
    }
}
