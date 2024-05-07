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

    /**
     *  Reglas de validación que se aplicaran al request
     * @return array
     */
    // public function rules()
    // {
    //     $id = ($model = $this->route('inventario'))? $model->idInventario: 'NULL';

    //     $rules = [
    //         'numeroInventario' => "|max:6|unique:sigh.farmInventario,numeroInventario,$id,idInventario", 
    //        // 'Nombre' => "required|unique:sigh.Establecimientos,Nombre,$id,IdEstablecimiento", 

    //       // 'idInventario' => 'nullable|integer',
    //        'idAlmacen' => 'nullable|integer',
    //       // 'numeroInventario'=> 'nullable|string',
    //         'FechaCierre' => 'nullable|datetime',
            
    //         'FechaCreacion' => 'nullable|datetime',
    //         'FechaModificacion' => 'nullable|datetime',
            
    //         'idEstadoInventario' => 'nullable|integer',
    //         'idUsuario' => 'nullable|integer',
    //         'idTipoInventario' => 'nullable|integer',
            
    //     ];

      

    //     return $rules;
       
        
    // }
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
           // 'idInventario' => 'nullable|integer',
           // 'idProducto' => 'nullable|integer',
        //     "Detalles.*.Cantidad" => 'nullable|integer',
        //    // 'Cantidad'=> 'nullable|integer',
        //     'Precio' => 'nullable|numeric',
        //     'Total' => 'nullable|numeric',
        //     'CantidadSaldo' => 'nullable|integer',
        //     'CantidadFaltante' => 'nullable|integer',
        //     'CantidadSobrante' => 'nullable|integer',
      

        ];
    }
    

}
