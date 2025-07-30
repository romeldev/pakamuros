<?php

namespace Modules\Common\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CondicionTrabajoRequest extends FormRequest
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
        $id = ($model = $this->route('condiciontrabajo'))? $model->IdCondicionTrabajo: 'NULL';

        $rules = [

            'Descripcion' => 'required|string|max:100|unique:sigh.TiposCondicionTrabajo,Descripcion,' . $id.',IdCondicionTrabajo',
            'Estado' => [
                'required',
                'boolean',
                function ($attribute, $value, $fail) use ($id) {
                    // Si se está intentando desactivar el estado
                    if ($value === false && $id) {
                        $condicionTrabajo = \App\SIGH\Models\Maestra\CondicionTrabajo::find($id);

                        if ($condicionTrabajo && $condicionTrabajo->empleados()->exists()) {
                            $fail('La condición laboral ya tiene empleados asignados.');
                        }
                    }
                },
            ],
            'IdRegimenLaboral' => 'nullable|integer',
            'IdCondicionHis' => 'required|integer',

        ];

        return $rules;
    }
}
