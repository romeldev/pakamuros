<?php

namespace Modules\Common\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SolicitudProcedimientoCabRequest extends FormRequest
{
    /**
     *  Reglas de validación que se aplicaran al request
     * @return array
     */
    public function rules()
    {
        $id = ($model = $this->route('solicitudProcedimientoCab'))? $model->IdCab: 'NULL';

        $rules = [
            'IdCuenta' => 'required:integer',
            'Fecha' => 'required:date',
            'Detalles' => 'required:array',
            'Detalles.*.IdProducto' => 'required:integer',
            'Detalles.*.Cantidad' => 'required:integer',
            'Detalles.*.IdDiagnostico' => 'required:integer',
            // 'IdProducto' => "required:integer|unique:sigh.SolicitudProcedimientos,IdProducto,{$id},IdSolicitudProc,IdCuenta,{$this->IdCuenta}",
        ];
        return $rules;
    }
}
