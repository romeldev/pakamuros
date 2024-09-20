<?php

namespace Modules\Common\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class TiposOrdenRequest extends FormRequest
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
        // Obtener el ID del modelo desde la ruta o definirlo como NULL si es creación
        $id = ($model = $this->route('tiposorden')) ? $model->IdTipoOrden : null;

        if ($this->isMethod('post')) {
            // Validación para creación (método POST)
            return [
                'IdTipoOrden' => 'required|integer|unique:sigh.CajasTiposOrden,IdTipoOrden',
                'Descripcion' => 'required|string|max:20|unique:sigh.CajasTiposOrden,Descripcion',
            ];
        }

        if ($this->isMethod('put') || $this->isMethod('patch')) {
            // Validación para actualización (método PUT o PATCH)
            return [
                'Descripcion' => 'required|string|max:20|unique:sigh.CajasTiposOrden,Descripcion,' . $id . ',IdTipoOrden',
            ];
        }

        return [];
    }
}
