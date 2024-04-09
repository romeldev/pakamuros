<?php

namespace Modules\Farmacia\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AlmacenRequest extends FormRequest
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
            'idAlmacen' => 'nullable|integer',
            'descripcion' => 'required|string',
            'idTipoLocales'=> 'nullable|string',
            'idTipoSuministro' => 'nullable|string',
            'idEstado' => 'nullable|integer',
            'codigoSISMED' => 'nullable|string',
            'regenerarDias' => 'required|string',
            'regenerarHora' => 'nullable|string',
            'regenerarEstado' => 'required|string',
           
           
        ];
    }
    

}
