<?php

namespace Modules\Common\Http\Requests;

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
    public function rules()
    {
        $id = ($model = $this->route('inventario'))? $model->idInventario: 'NULL';

        $rules = [
            'Codigo' => "required|max:6|unique:sigh.Establecimientos,Codigo,$id,IdEstablecimiento", 
            'Nombre' => "required|unique:sigh.Establecimientos,Nombre,$id,IdEstablecimiento", 

           'idInventario' => 'nullable|integer',
           'idAlmacen' => 'nullable|integer',
           'numeroInventario'=> 'nullable|string',
            'FechaCierre' => 'nullable|datetime',
            
            'FechaCreacion' => 'nullable|datetime',
            'FechaModificacion' => 'nullable|datetime',
            
            'idEstadoInventario' => 'nullable|integer',
            'idUsuario' => 'nullable|integer',
            'idTipoInventario' => 'nullable|integer',
            
        ];

      

        return $rules;
       
        
    }
}
