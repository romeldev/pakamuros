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
        $paquete = ($model = $this->route('factCatalogoPaquete'))? $model->idFactPaquete: 'NULL';

        return [
            // 'Codigo' => 'required|string|max:255',
            // 'Descripcion' => 'required|string|max:255',
            'Codigo' => 'required|string|max:10|unique:sigh.FactCatalogoPaquete,Codigo,' . $paquete.',idFactPaquete',
            'Descripcion' => 'required|string|max:100|unique:sigh.FactCatalogoPaquete,Descripcion,' . $paquete.',idFactPaquete',
            'idTipoFinanciamiento' => 'required|integer',
            'FechaCreacion' => 'nullable|date',
            'idUsuario' => 'nullable|integer',
            'idEstado' => 'required|integer',
            'TipoPaquete' => 'required|integer',
            'IdPuntoCarga' => 'required',
            'Detalles' => 'required|array|min:1',
            'Detalles.*.idPuntoCarga' => 'required',
            'Detalles.*.idProducto' => 'required|integer',
            'Detalles.*.Cantidad' => 'required|integer|min:1',
            'Detalles.*.Precio' => 'required|numeric|min:0',
            'Detalles.*.Importe' => 'required|numeric|min:0',
        ];
    }
}
