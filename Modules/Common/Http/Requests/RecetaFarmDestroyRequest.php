<?php

namespace Modules\Common\Http\Requests;

use App\SIGH\Models\Common\Atencion;
use App\SIGH\Models\Common\Receta;
use Illuminate\Foundation\Http\FormRequest;

class RecetaFarmDestroyRequest extends FormRequest
{
    public $receta;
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
        $this->receta = $this->route('recetaFarm');
        $rules = [

        ];



        return $rules;
    }

    public function withValidator($validator)
    {
        if( !$validator->fails() ) {
            $validator->after(function ($validator) {
                //$this->validarRecetaEspecial($validator);
            });
        }
    }

    public function validarRecetaEspecial($validator){
        if($this->receta->EsRecetaEspecial){
            $validator->errors()->add('message', 'Una receta especial solo se puede anular');
        }

    }
}
