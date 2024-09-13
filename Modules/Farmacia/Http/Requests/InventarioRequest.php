<?php

namespace Modules\Farmacia\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class InventarioRequest extends FormRequest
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
        return [
            //
            'idInventario' => 'nullable|integer',
            'idAlmacen' => 'nullable|integer',
            'numeroInventario'=> 'nullable|string',
         //  'FechaCierre' => 'nullable|datetime',
          'FechaCierre' => 'nullable|date_format:Y-m-d',
            //'FechaCreacion' => 'nullable|datetime',
            'FechaCreacion' => 'nullable|date_format:Y-m-d',
            //'FechaModificacion' => 'nullable|datetime',
           'FechaModificacion' => 'nullable|date_format:Y-m-d',
            'idEstadoInventario' => 'required|integer',
            'idUsuario' => 'nullable|integer',
            'idTipoInventario' => 'required|integer',
            //
        ];
    }


}
