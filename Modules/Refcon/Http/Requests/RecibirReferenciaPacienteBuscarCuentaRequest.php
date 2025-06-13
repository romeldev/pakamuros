<?php

namespace Modules\Refcon\Http\Requests;

use App\SIGH\Models\Common\Atencion;
use Illuminate\Foundation\Http\FormRequest;


class RecibirReferenciaPacienteBuscarCuentaRequest extends FormRequest
{   
    
    public $recibirReferencia;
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

                if(isset($atencion->DatosAdicionales->RecibirPacienteRefcon->IdRecibirReferenciaPaciente)) {
                    $validator->errors()->add('IdCuenta', 'El IdReferencia de la cuenta ya fue envia a refcon');
                }
                
            });
        }
    }
}
