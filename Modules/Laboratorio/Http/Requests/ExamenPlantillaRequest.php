<?php

namespace Modules\Laboratorio\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ExamenPlantillaRequest extends FormRequest
{
    public function rules()
    {
        $examen = $this->route('examen');
        $unique = $examen ? 'unique:ExamenPlantillas,Descripcion,' . $examen->IdExamenPlantilla . ',IdExamenPlantilla' : 'unique:ExamenPlantillas,Descripcion';
        $isChild = $this->Child;
        return [
            'IdExamenPlantilla' => "nullable",
            'Descripcion' => "required|$unique",
            'Codigo' => "nullable",
            'Activo' => "required",
            'Confidencial' => "required",
            'IdAreaLaboratorio' => "required",
            'ParentsId' => 'nullable',
            'Prioridad' => 'nullable',
            'Child' => 'required',
            'Automatico' => 'required',
            'CustomView' => 'nullable',
            'Pruebas' => $isChild ? 'required|array|min:1' : 'nullable',
        ];
    }

    /**
     * Get the error messages for the defined validation rules.
     *
     * @return array
     */
    public function attributes()
    {
        return [
            'Descripcion' => 'Descripción',
            'Codigo' => 'Código',
            'Activo' => 'Estado',
            'Confidencial' => 'Confidencial',
            'IdAreaLaboratorio' => 'Área de laboratorio',
            'ParentsId' => 'Padres',
            'Prioridad' => 'Prioridad',
            'Automatico' => 'Automático',
            'CustomView' => 'Vista personalizada',
            'Pruebas' => 'Pruebas',
        ];
    }
}
