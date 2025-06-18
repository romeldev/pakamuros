<?php

namespace Modules\ConsultaExterna\Http\Requests;

use App\SIGH\Models\Common\Atencion;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Modules\ConsultaExterna\Models\HisLab;

class AtencionProcedimientoRequest extends FormRequest
{

    public function authorize()
    {
        return true;
    }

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

            'LabNumeric'   => $this->getLabValidation('IdHisLab'),
            'Lab2Numeric'  => $this->getLabValidation('IdHisLab2'),
            'Lab3Numeric'  => $this->getLabValidation('IdHisLab3'),
        ];

        $atencion = Atencion::find($this->IdAtencion);

        if($atencion->ServicioIngreso->HisProgramas){
            $rules['IdSubclasificacionDx'] = "required|integer";
        }

        if($this->IdEvolucion) {
            $rules['IdProducto'] = "required|integer|unique:atenciones_procedimientos,IdProducto,$id,IdAtencionProcedimiento,IdAtencion,$this->IdAtencion,IdEvolucion,$this->IdEvolucion";
        }else {
            $rules['IdProducto'] = "required|integer|unique:atenciones_procedimientos,IdProducto,$id,IdAtencionProcedimiento,IdAtencion,$this->IdAtencion";
        }

        return $rules;
    }

    public function messages()
    {
        return [
            'IdSubclasificacionDx.required' => 'El campo tipo es obligatorio'
        ];
    }

    public function withValidator($validator)
    {
        if( !$validator->fails() ) {
            $validator->after(function ($validator) {

            });
        }
    }

    private function getLabValidation($labField)
    {
        return [
            'nullable',
            Rule::requiredIf(function () use ($labField) {
                $hisLab = $this->{$labField} ? HisLab::find($this->{$labField}) : null;
                return $hisLab && $hisLab->Codigo == 999999;
            }),
            'numeric'
        ];
    }
}
