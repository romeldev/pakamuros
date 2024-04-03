<?php

namespace Modules\Common\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class EstablecimientoRequest extends FormRequest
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
        $id = ($model = $this->route('establecimiento'))? $model->IdEstablecimiento: 'NULL';

        $rules = [
           // 'IdServicio' => 'required', 
          // 'Codigo' => 'required|unique:posts|max:255',
            'Codigo' => "required|max:6|unique:sigh.Establecimientos,Codigo,$id,IdEstablecimiento", 
            'Nombre' => "required|unique:sigh.Establecimientos,Nombre,$id,IdEstablecimiento", 

           'IdDistrito' => 'nullable|integer',
           'IdTipoSubsector' => 'nullable|integer',
           'IdTipo'=> 'nullable|integer',
            'CodigoInstitucion' => 'nullable|string',
            
            'CodigoClasificación' => 'nullable|string',
            'codigoTipo' => 'nullable|integer',
            
            'CódigoDISA' => 'nullable|integer',
            'Dirección' => 'nullable|string',
            'Cnorte' => 'nullable|string',
            'Ceste' => 'nullable|string',
            'Cota' => 'nullable|integer',
            'CodigoTipoCat' => 'nullable|integer',
            
            'Estado' => 'nullable|integer',
            'CodigoRed' => 'nullable|integer',
            'CodigoMicorred' => 'nullable|integer',
            
            'Telefono' => 'nullable|string',
           'Horario' => 'nullable|string',
           'Tipo' => 'nullable|string',
        ];

      

        return $rules;
       
        
    }
}
