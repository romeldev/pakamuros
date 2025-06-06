<?php

namespace Modules\Refcon\Http\Requests;

use App\Models\Atencion;
use Illuminate\Foundation\Http\FormRequest;
use Modules\Refcon\Models\RecibirCita;

class RecibirCitaBuscarCuentaRequest extends FormRequest
{   
    
    public $cita;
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
                $atencion = Atencion::where('IdCuentaAtencion',$this->IdCuenta)->first();
                //dd($at)
                $this->cita = RecibirCita::where('IdAtencion',$atencion->IdAtencion)->first();
                if($this->cita) {
                    $validator->errors()->add('IdCuenta', 'La cuenta ya fue registrada');
                }

            });
        }
    }
}
