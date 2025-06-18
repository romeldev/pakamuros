<?php

namespace Modules\ConsultaExterna\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AnularEgresoRequest extends FormRequest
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
        $this->atencion = $this->route('atencion');

        $rules = [
     
        ];

        return $rules;
    }

    public function withValidator($validator)
    {
        if( !$validator->fails() ) {
            $validator->after(function ($validator) {

                // VALIDAR QUE EL FUA NO ESTE AUDITADO
                if($this->atencion->Fua->IdEstado && $this->atencion->Fua->IdEstado != 1) {
                    $validator->errors()->add('Fua', 'No se puede anular el egreso ya que el estado del FUA es '.$this->atencion->Fua->Estado->Descripcion);
                }

                // VALIDAR QUE NO TENGA UNA CONTRAREFERENCIA O REFERENCIA
                if($this->atencion->Contrareferencia->IdSolicitud) {
                    $validator->errors()->add('Contrareferencia', 'No se puede anular el egreso, ya que se registró la contrareferencia');
                }

                if($this->atencion->Referencia->IdSolicitud) {
                    $validator->errors()->add('Referencia', 'No se puede anular el egreso, ya que se registró la referencia');
                }
            });
        }
    }
}
