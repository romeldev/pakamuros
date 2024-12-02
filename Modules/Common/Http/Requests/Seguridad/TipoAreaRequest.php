<?php

namespace Modules\Common\Http\Requests\Seguridad;

use Illuminate\Foundation\Http\FormRequest;

class TipoAreaRequest extends FormRequest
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
        $id = ($model = $this->route('tipoarea')) ? $model->IdTipoArea : null;

        $rules = [
            'Descripcion' => 'required|max:100|min:8|unique:sigh.TipoArea,Descripcion,'.$id.',IdTipoArea',
            'Estado' => 'required|boolean'
        ];

        return $rules;
    }
}
