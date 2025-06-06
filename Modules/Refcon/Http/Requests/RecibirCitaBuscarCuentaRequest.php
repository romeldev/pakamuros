<?php

namespace Modules\Refcon\Http\Requests;

use App\Models\Atencion;
use Illuminate\Foundation\Http\FormRequest;
use Modules\Refcon\Models\RecibirCita;

class RecibirCitaBuscarCuentaRequest extends FormRequest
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
        
        $rules = [
            'IdCuenta' => 'required|integer',
        ];

        return $rules;
    }

    public function withValidator($validator)
    {
        if( !$validator->fails() ) {
            $validator->after(function ($validator) {

                $atencion = Atencion::where('IdCuentaAtencion',$this->IdCuenta)->first();

                if(!$atencion){
                    $validator->errors()->add('IdCuenta', 'La cuenta no existe');
                    return;
                } 

                $cita = RecibirCita::where('IdAtencion',$atencion->IdAtencion)->first();
                if($cita) {
                    $validator->errors()->add('IdCuenta', 'La cuenta ya fue registrada');
                }

            });
        }
    }
}
