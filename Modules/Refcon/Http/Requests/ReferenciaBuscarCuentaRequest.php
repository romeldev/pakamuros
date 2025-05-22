<?php

namespace Modules\Refcon\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use App\SIGH\Models\Common\Atencion;

class ReferenciaBuscarCuentaRequest extends FormRequest
{   
    
    public $atencion;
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
            'NroCuenta' => 'required|integer|exists:sigh.Atenciones,IdCuentaAtencion',
        ];

        return $rules;
    }

    public function withValidator($validator)
    {
        if( !$validator->fails() ) {
            $validator->after(function ($validator) {
                $this->atencion = Atencion::findByCuenta($this->NroCuenta);

                // Validar que la cuenta este atendido
                /*if( !$this->atencion->FechaEgreso ) {
                    $validator->errors()->add('NroCuenta', 'La atención no tiene egreso.');
                }*/

                // Validar que la cuenta no tenga una referencia
                /*if($this->atencion->Referencia->IdSolicitud) {
                    $validator->errors()->add('NroCuenta', 'La atención ya fue registrada.');
                }*/
            });
        }
    }
}
