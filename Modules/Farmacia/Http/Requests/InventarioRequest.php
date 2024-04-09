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
            'FechaCierre' => 'nullable|datetime',
            'FechaCreacion' => 'required',
            'FechaModificacion' => 'nullable|datetime',
            'idEstadoInventario' => 'required|integer',
            'idUsuario' => 'nullable|integer',
            'idTipoInventario' => 'required|integer',
            //
            
           // 'IdAlmacenOrigen' => "required|numeric",
           // 'IdAlmacenDestino' => "required|numeric",
            //
          //  'IdTipoConcepto' => "required|numeric",

            // PRODUCTOS
             'TipoPrecioNiN' => "nullable",
             'EsUnaDonacionOestrategico' => "nullable",
          //  "Detalles" => "required|array|gt:0",
            // "Detalles.*.IdProducto" => "required|numeric",
            // "Detalles.*.Cantidad" => "required|numeric|gt:0",
            // "Detalles.*.Precio" => "required|numeric|gt:0",
            // 'Detalles.*.Total'  => 'required|numeric|gt:0',
        ];
    }
    

}
