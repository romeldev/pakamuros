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
        // return [
        //     //
        //     'idInventario' => 'nullable|integer',
        //     'idProducto' => 'nullable|integer',
        //     'Cantidad'=> 'required|integer',
        //     'Precio' => 'nullable|numeric',
        //     'Total' => 'nullable|numeric',
        //     'CantidadSaldo' => 'nullable|integer',
        //     'CantidadFaltante' => 'nullable|integer',
        //     'CantidadSobrante' => 'nullable|integer',
          
        //     //
            
        // //    // 'IdAlmacenOrigen' => "required|numeric",
        // //    // 'IdAlmacenDestino' => "required|numeric",
        // //     //
        // //   //  'IdTipoConcepto' => "required|numeric",

        // //     // PRODUCTOS
        // //    //  'TipoPrecioNiN' => "nullable",
        // //     // 'EsUnaDonacionOestrategico' => "nullable",
        // //   //  "Detalles" => "required|array|gt:0",
        // //     "Detalles.*.IdProducto" => "required|numeric",
        // //     "Detalles.*.IdTipoSalidaBienInsumo" => "required|numeric",
        // //     "Detalles.*.Cantidad" => "required|numeric|gt:0",
        // //     "Detalles.*.Precio" => "required|numeric|gt:0",
        // //     'Detalles.*.Total'  => 'required|numeric|gt:0',
        // //     'Detalles.*.RegistroSanitario'  => 'required|numeric|gt:0',
        // //     'Detalles.*.Lote'  => 'required|numeric|gt:0',
        // //     'Detalles.*.FechaVencimiento'  => 'required|datetime',
        // ];

        $id = ($model = $this->route('inventario'))? $model->idInventario: 'NULL';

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
