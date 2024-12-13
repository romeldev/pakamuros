<?php

namespace Modules\Common\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class TipoDiagnosticoRequest extends FormRequest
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
        $id = ($model = $this->route('tipodiagnostico'))? $model->Id: 'NULL';

        $rules = [

            'Descripcion' => 'required|string|max:100|unique:HisTiposActividad,Descripcion,' . $id.',Id',
            'Tipo' => 'required|string|min:2|max:4|unique:HisTiposActividad,Tipo,' . $id.',Id',

        ];

        return $rules;
    }
}
