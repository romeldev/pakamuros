<?php

namespace Modules\Common\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class GestionCamaRequest extends FormRequest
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
        $id = ($model = $this->route('gestioncama'))? $model->IdCama: 'NULL';

        $rules = [

            'Codigo' => 'required',
            // 'Codigo' => 'required|unique:sigh.camas,Codigo,' . $id.',IdCama',
            'IdPaciente' => 'nullable|integer',
            'IdServicioPropietario' => 'required|integer',
            'IdServicioUbicacionActual' => 'required|integer',
            'IdTiposCama' => 'required|integer',
            'IdCondicionOcupacion' => 'required|integer',
            'IdEstadoCama' => 'required|integer',
            'CodigoFisico' => 'required|string',
            'EsVirtual' => ['required', 'boolean'],
            'EsAislado' => [
                'required',
                'boolean',
                function ($attribute, $value, $fail) {
                    if ($value && (bool) $this->input('EsVirtual')) {
                        $fail('La Cama no puede ser Aislada y Adicional al mismo tiempo.');
                    }
                },
            ],
            'Estado' => 'required|boolean',
        ];

        return $rules;
    }
}
