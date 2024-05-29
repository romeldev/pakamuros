<?php

namespace Modules\Common\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\DB;

class DepartamentoHospitalRequest extends FormRequest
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
        $id = ($model = $this->route('departamento'))? $model->IdDepartamento: 'NULL';

        $rules = [
           // 'IdServicio' => 'required', 
          // 'Codigo' => 'required|unique:posts|max:255',
           
            // 'Nombre' => "required|unique:sigh.DepartamentosHospital,Nombre,$id,IdDepartamento", 

        //    'IdDistrito' => 'nullable|integer',
              'Nombre' => 'nullable|string',
         
        ];

      

        return $rules;
       
        
    }
}
