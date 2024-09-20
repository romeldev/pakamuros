<?php

namespace Modules\Common\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CajaTurnoRequest extends FormRequest
{
    /**
     * Determina si el usuario tiene autorización
     * @return bool
     */
    public function authorize()
    {
        return true;
    }


    public function rules()
    {
        // Obtener el ID del modelo desde la ruta o definirlo como NULL si es creación
        $id = ($model = $this->route('cajaturno')) ? $model->IdTurno : null;

        if ($this->isMethod('post')) {
            // Validación para creación (método POST)
            return [
                'IdTurno' => 'required|integer|unique:sigh.CajaTurno,IdTurno',
                'Descripcion' => 'required|string|max:20|unique:sigh.CajaTurno,Descripcion',
            ];
        }

        if ($this->isMethod('put') || $this->isMethod('patch')) {
            // Validación para actualización (método PUT o PATCH)
            return [
                'Descripcion' => 'required|string|max:20|unique:sigh.CajaTurno,Descripcion,' . $id . ',IdTurno',
            ];
        }

        return [];
    }
}
