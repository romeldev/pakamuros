<?php

namespace Modules\Common\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\DB;

class DepartamentoHospitalRequest extends FormRequest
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
        $id = ($model = $this->route('departamentos')) ? $model->IdDepartamento : null;

        if ($this->isMethod('post')) {
            // Validación para creación (método POST)
            return [
                'IdDepartamento' => 'required|integer|unique:sigh.DepartamentosHospital,IdDepartamento',
                'Nombre' => 'required|string|max:100|unique:sigh.DepartamentosHospital,Nombre',
            ];
        }

        if ($this->isMethod('put') || $this->isMethod('patch')) {
            // Validación para actualización (método PUT o PATCH)
            return [
                'Nombre' => 'required|string|max:100|unique:sigh.DepartamentosHospital,Nombre,' . $id . ',IdDepartamento',
            ];
        }

        return [];
    }

}
