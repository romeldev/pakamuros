<?php

namespace Modules\Emergencia\Http\Requests;

use App\SIGH\Models\Common\Atencion;
use App\SIGH\Models\Maestra\EstadoAtencion;
use App\SIGH\Models\Maestra\TipoServicio;
use Illuminate\Foundation\Http\FormRequest;

class AdmisionBuscarCuentaOrigenRequest extends FormRequest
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
            'IdCuenta' => "required|integer|exists:sigh.Atenciones,IdCuentaAtencion",
        ];
        return $rules;
    }

    public function messages()
    {
        return [
            'IdCuenta.required' => 'Ingrese la cuenta de origen',
            'IdCuenta.exists' => 'La cuenta de origen no existe',
            'IdCuenta.integer' => 'El numero de cuenta debe ser un número',
        ];
    }

    public function withValidator($validator)
    {
        if( !$validator->fails() ) {
            $validator->after(function ($validator) {
                if( $errors = $this->validarCuentaOrigen() ){
                    foreach($errors as $key => $message) $validator->errors()->add('IdTriaje', $message);
                }
            });
        }
    }

    public function validarCuentaOrigen()
    {
        $errors = null;
        $atencion = Atencion::where('IdCuentaAtencion', $this->IdCuenta)->first();

        if(!in_array($atencion->IdTipoServicio, [TipoServicio::CONSULTA_EXTERNA, TipoServicio::EMERGENCIA])) {
            $errors[] = 'La cuenta de origen debe ser de emergencia o consulta externa.';
            return $errors;
        }
        
        if($atencion->idEstadoAtencion=== EstadoAtencion::ANULADO) {
            $errors[] = 'La cuenta de origen esta anulada.';
            return $errors;
        }

        if(!$atencion->FechaEgreso) {
            $errors[] = 'La cuenta de origen no tiene egreso.';
            return $errors;
        }

        if($atencion->DestinoAtencion->Codigo !== 'H') {
            $errors[] = 'El destino de la cuenta de origen no es hospitalización.';
            return $errors;
        }

        // verificar si la cuenta de origen ya fue admitida
        $used = Atencion::where('IdCuentaOrigen', $this->IdCuenta)
            ->where('idEstadoAtencion', '<>', EstadoAtencion::ANULADO)->exists();

        if($used) {
            $errors[] = 'La cuenta de origen ya fue admitida.';
            return $errors;
        }
    }
}
