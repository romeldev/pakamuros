<?php

namespace Modules\Procedimiento\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AnularEgresoRequest extends FormRequest
{

    public $orden;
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
        $this->orden = $this->route('orden');

        $rules = [
     
        ];

        return $rules;
    }

    public function withValidator($validator)
    {
        if( !$validator->fails() ) {
            $validator->after(function ($validator) {

                if($this->EsConsultaExterna){
                    $atencion = $this->orden->AtencionProcedimiento;
                    // VALIDAR QUE EL FUA NO ESTE AUDITADO
                    if($atencion->Fua->IdEstado && $atencion->Fua->IdEstado != 1) {
                        $validator->errors()->add('Fua', 'No se puede anular el egreso ya que el estado del FUA es '.$atencion->Fua->Estado->Descripcion);
                    }

                    // VALIDAR QUE NO TENGA UNA CONTRAREFERENCIA O REFERENCIA
                    if($atencion->Contrareferencia->IdSolicitud) {
                        $validator->errors()->add('Contrareferencia', 'No se puede anular el egreso, ya que se registró la contrareferencia');
                    }

                    if($atencion->Referencia->IdSolicitud) {
                        $validator->errors()->add('Referencia', 'No se puede anular el egreso, ya que se registró la referencia');
                    }
                }
                
            });
        }
    }
}
