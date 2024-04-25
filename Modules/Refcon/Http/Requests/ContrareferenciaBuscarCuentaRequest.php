<?php

namespace Modules\Refcon\Http\Requests;

use App\SIGH\Models\Common\Atencion;
use App\SIGH\Models\Maestra\TipoReferencia;
use Illuminate\Foundation\Http\FormRequest;
use Modules\Refcon\Models\Solicitud;

class ContrareferenciaBuscarCuentaRequest extends FormRequest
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
                if( !$this->atencion->FechaEgreso ) {
                    $validator->errors()->add('NroCuenta', 'La atención no tiene egreso.');
                }

                // Validar que la cuenta sea de referencia
                if( $this->atencion->Origen->Codigo !== 'R' ) {
                    $validator->errors()->add('NroCuenta', 'El origen de la atención no es una referencia.');
                }

                // Validar que la cuenta sea una referencia minsa
                if( $this->atencion->Origen->Codigo === 'R' && $this->atencion->DatosAdicionales->IdTipoReferenciaOrigen !== TipoReferencia::MINSA) {
                    $validator->errors()->add('NroCuenta', 'El origen de la atención no es una referencia MINSA.');
                }

                // Validar que la cuenta no tenga una contrareferencia
                // if($this->atencion->Contrareferencia->IdSolicitud) {
                //     $validator->errors()->add('NroCuenta', 'La referencia de la atención ya fue contrareferida.');
                // }
            });
        }
    }
}
