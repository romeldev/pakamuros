<?php

namespace Modules\Common\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CatalogoBienInsumoRequest extends FormRequest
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
        $id = ($model = $this->route('catalogoBienInsumo'))? $model->IdProducto: 'NULL';

        $rules = [
            'Codigo' => 'required|unique:sigh.FactCatalogoBienesInsumos,Codigo,'.$id.',IdProducto',
            'Nombre' => 'required',
            'Denominacion' => 'required',
            'IdGrupoFarmacologico' => 'required|integer',
            'TipoProductoSismed' => 'required',
            'TipoProducto' => 'required|integer',
            'IdSubGrupoFarmacologico' => 'required|integer',
            'IdGrupoFarmacologico' => 'required|integer',
            'IdTipoSalidaBienInsumo' => 'required|integer',
        ];

        return $rules;
    }
}
