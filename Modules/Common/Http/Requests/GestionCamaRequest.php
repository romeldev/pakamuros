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
            'EsVirtual' => 'nullable|boolean',
            'Estado' => 'required|integer',
            'EsAislado' => 'required|boolean',
        ];

        return $rules;
    }
}
