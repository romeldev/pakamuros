<?php

namespace Modules\Farmacia\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class InventarioCabeceraRequest extends FormRequest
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

        // $id = ($model = $this->route('inventario'))? $model->idInventario: 'NULL';

        $rules = [


            'idInventario' => 'nullable|integer',
                'idProducto' => 'nullable|integer',
                'Cantidad'=> 'required|integer',
                'Precio' => 'nullable|float',
                'Total' => 'nullable|float',
                'CantidadSaldo' => 'nullable|integer',
                'CantidadFaltante' => 'nullable|integer',
                'CantidadSobrante' => 'nullable|integer',
        ];

        return $rules;


    }



}
