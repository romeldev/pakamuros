<?php

namespace Modules\Procedimiento\Http\Requests;

use App\SIGH\Models\Common\Atencion;
use App\SIGH\Models\Common\Diagnostico;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Modules\ConsultaExterna\Models\HisLab;
use Modules\Procedimiento\Models\OrdenDiagnostico;

class AtencionDiagnosticoRequest extends FormRequest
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
        //$id = 'NULL';
        $id = ($model = $this->route('atencionDiagnostico'))? $model->IdAtencionDiagnostico : 'NULL';
        $rules = [
            'IdOrden' => 'required|integer',
            'IdDiagnostico' => "required|integer|unique:ProcOrdenDiagnosticos,IdDiagnostico,$id,IdOrdenDiagnostico,IdOrden,$this->IdOrden",
            'IdClasificacionDx' => 'required|integer',
            'IdSubClasificacionDx' => 'required|integer',
            //'IdHisLab'    => 'required'
            'LabNumeric'   => $this->getLabValidation('IdHisLab'),
            'Lab2Numeric'  => $this->getLabValidation('IdHisLab2'),
            'Lab3Numeric'  => $this->getLabValidation('IdHisLab3'),
        ];

        return $rules;
    }

    public function withValidator($validator)
    {
        if( !$validator->fails() ) {
            $validator->after(function ($validator) {
                /*$atencion = Atencion::find($this->IdAtencion);
                $diagnostico = Diagnostico::find($this->IdDiagnostico);

                if( $errors = $diagnostico->validarSexoYEdad($atencion->paciente->IdTipoSexo, $atencion->IdTipoEdad, $atencion->Edad) ){
                    foreach($errors as $key => $message) $validator->errors()->add('IdDiagnostico', $message);
                }*/
                $diagnostico = OrdenDiagnostico::where('IdDiagnostico', $this->IdDiagnostico)
                                                    ->where('IdClasificacionDx', $this->IdClasificacionDx)
                                                    ->first();
                if($diagnostico) $validator->errors()->add('IdDiagnostico', 'Diagnostico ya registrado');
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
