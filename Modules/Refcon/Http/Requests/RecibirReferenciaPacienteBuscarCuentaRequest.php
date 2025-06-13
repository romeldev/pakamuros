<?php

namespace Modules\Refcon\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Modules\Refcon\Models\RecibirCita;
use Modules\Refcon\Models\RecibirReferenciaPaciente;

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
            'IdCuenta' => 'required|integer|exists:sigh.Atenciones,IdCuentaAtencion',
        ];

        return $rules;
    }

    public function withValidator($validator)
    {
        if( !$validator->fails() ) {
            $validator->after(function ($validator) {
                
                $this->recibirReferencia = RecibirReferenciaPaciente::where('IdCuenta',$this->IdCuenta)->first();
                if($this->recibirReferencia) {
                    $validator->errors()->add('IdCuenta', 'La cuenta ya fue registrada');
                }
                
            });
        }
    }
}
