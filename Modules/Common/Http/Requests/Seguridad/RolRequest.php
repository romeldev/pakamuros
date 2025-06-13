<?php

namespace Modules\Common\Http\Requests\Seguridad;

use Illuminate\Foundation\Http\FormRequest;

class RolRequest extends FormRequest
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
        $id = ($model = $this->route('rol'))? $model->IdRol: 'NULL';

        $rules = [
            'Nombre' => "required|unique:sigh.Roles,nombre,$id,IdRol",
        ];
        // Validación para evitar cambiar el estado si tiene empleados asociados
        if ($this->isMethod('patch') || $this->isMethod('put')) {
            $rol = $this->route('rol');
            if ($rol && $rol->empleados()->exists()) {
                // Forzar a mantener el estado actual
                $rules['Estado'] = 'in:'.$rol->Estado;
            }
        }

        return $rules;
    }
    public function messages()
    {
        return [
            'Estado.in' => 'No se puede cambiar el estado de un rol que está asignado a empleados',
        ];
    }
}
