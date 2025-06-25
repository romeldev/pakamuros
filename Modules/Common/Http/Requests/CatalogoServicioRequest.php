<?php

namespace Modules\Common\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CatalogoServicioRequest extends FormRequest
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

        $id = ($model = $this->route('catalogoServicio'))? $model->IdProducto: 'NULL';

        $rules = [
            'Codigo' => 'required|unique:sigh.FactCatalogoServicios,Codigo,'.$id.',IdProducto',
            'Nombre' => 'required',
            'NombreMinsa' => 'required',

            'IdServicioGrupo' => 'required|integer',
            'IdServicioSubGrupo' => 'required|integer',

            'IdCentroCosto' => 'required|integer',
            'IdPartida' => 'required|integer',

            'EsCpt' => 'required',
            'CodigoHis' => 'nullable|exists:ActividadesHis,Codigo',
        ];

        return $rules;
    }
}
