<?php

namespace Modules\ConsultaExterna\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AtencionProcedimientoRequest extends FormRequest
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
        $id = ($model = $this->route('atencionProcedimiento'))? $model->IdAtencionProcedimiento : 'NULL';

        $rules = [
            'IdAtencion' => 'required|integer',
            'IdProducto' => "required|integer|unique:atenciones_procedimientos,IdProducto,$id,IdAtencionProcedimiento,IdAtencion,$this->IdAtencion",
            'IdDiagnostico' => "required|integer",
            'CantidadSolicitada' => "required|integer|gt:0",
            'CantidadEjecutada' => "nullable|integer|gt:0|lte:CantidadSolicitada",
            //'IdSubclasificacionDx' => "required|integer",
            //'IdHisLab' => "required"
        ];


        if($this->IdEvolucion) {
            $rules['IdProducto'] = "required|integer|unique:atenciones_procedimientos,IdProducto,$id,IdAtencionProcedimiento,IdAtencion,$this->IdAtencion,IdEvolucion,$this->IdEvolucion";
        }else {
            $rules['IdProducto'] = "required|integer|unique:atenciones_procedimientos,IdProducto,$id,IdAtencionProcedimiento,IdAtencion,$this->IdAtencion";
        }

        return $rules;
    }

    public function withValidator($validator)
    {
        if( !$validator->fails() ) {
            $validator->after(function ($validator) {

            });
        }
    }
}
