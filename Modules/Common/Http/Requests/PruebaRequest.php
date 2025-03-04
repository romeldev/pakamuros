<?php

namespace Modules\Common\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PruebaRequest extends FormRequest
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
        $id = ($model = $this->route('prueba')) ? $model->IdPrueba : null;

        $rules = [
            'Descripcion' => 'required|max:100|min:4|unique:sigh.Prueba,Descripcion,'.$id.',IdPrueba',
        ];

        return $rules;
    }
}
