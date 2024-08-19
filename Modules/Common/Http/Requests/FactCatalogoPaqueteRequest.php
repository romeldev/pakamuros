<?php

namespace Modules\Common\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class FactCatalogoPaqueteRequest extends FormRequest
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

        // $id = ($model = $this->route('factCatalogoPaquete'))? $model->idFactPaquete: 'NULL';

        $rules = [
            'Codigo' => 'required',
            // unique:sigh.FactCatalogoPaquete,Codigo,'.$id.',idFactPaquete',
            'Descripcion' => 'required',

            'idTipoFinanciamiento' => 'required',

            'FechaCreacion' => 'nullable',

            'idUsuario' => 'required',
            'idEstado' => 'required',
            'TipoPaquete' => 'required',

            'IdPuntoCarga' => 'required'
        ];

        return $rules;
    }
}
