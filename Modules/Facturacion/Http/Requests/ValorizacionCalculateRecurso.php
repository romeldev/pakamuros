<?php

namespace Modules\Facturacion\Http\Requests;

use App\SIGH\Models\Common\Atencion;
use Illuminate\Foundation\Http\FormRequest;
use Modules\Facturacion\Models\Valorizacion;
use Modules\SISPRO\Models\Fua;

class ValorizacionCalculateRecurso extends FormRequest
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
            'TipoRecurso' => 'required|string',
        ];

        if( $this->TipoRecurso == Valorizacion::TIPO_RECURSO_FUA ) {
            // $rules['CodigoRecurso'] = 'required|string|regex:/^\d{2}-\d+$/';
        } else {
            $rules['CodigoRecurso'] = 'required|integer';
        }

        return $rules;
    }

    public function withValidator($validator)
    {
        if( !$validator->fails() ) {
            $validator->after(function ($validator) {

                if($this->TipoRecurso == Valorizacion::TIPO_RECURSO_FUA) {
                    $fua = Fua::findByLoteCorrelativo($this->CodigoRecurso);
                    if($fua == null) {
                        $validator->errors()->add('CodigoRecurso', 'No se encontró el FUA');
                    }
                }

                if($this->TipoRecurso == Valorizacion::TIPO_RECURSO_ATENCION) {
                    $atencion = Atencion::findByIdCuenta($this->CodigoRecurso);
                    if($atencion == null) {
                        $validator->errors()->add('CodigoRecurso', 'No se encontró la atención');
                    }
                }

            });
        }
    }
}
