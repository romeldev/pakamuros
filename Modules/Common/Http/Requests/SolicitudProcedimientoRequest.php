<?php

namespace Modules\Common\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SolicitudProcedimientoRequest extends FormRequest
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
        $id = ($model = $this->route('solicitudProcedimiento'))? $model->IdSolicitudProc: 'NULL';
        
        $rules = [
            'IdCuenta' => 'required:integer',
            'IdProducto' => "required:integer|unique:sigh.SolicitudProcedimientos,IdProducto,{$id},IdSolicitudProc,IdCuenta,{$this->IdCuenta}",
            'Cantidad' => 'required|integer|gt:0',
            'IdDiagnostico' => 'required:integer',
        ];
        return $rules;
    }
}
