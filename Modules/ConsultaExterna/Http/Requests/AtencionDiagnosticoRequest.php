<?php

namespace Modules\ConsultaExterna\Http\Requests;

use App\SIGH\Models\Common\Atencion;
use App\SIGH\Models\Common\Diagnostico;
use Illuminate\Foundation\Http\FormRequest;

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
            'IdAtencion' => 'required|integer',
            'IdDiagnostico' => "required|integer|unique:sigh.AtencionesDiagnosticos,IdDiagnostico,$id,IdAtencionDiagnostico,IdAtencion,$this->IdAtencion",
            'IdClasificacionDx' => 'required|integer',
            'IdSubClasificacionDx' => 'required|integer',
            'labConfHIS'    => 'required'
        ];

        return $rules;
    }

    public function withValidator($validator)
    {
        if( !$validator->fails() ) {
            $validator->after(function ($validator) {
                $atencion = Atencion::find($this->IdAtencion);
                $diagnostico = Diagnostico::find($this->IdDiagnostico);

                if( $errors = $diagnostico->validarSexoYEdad($atencion->paciente->IdTipoSexo, $atencion->IdTipoEdad, $atencion->Edad) ){
                    foreach($errors as $key => $message) $validator->errors()->add('IdDiagnostico', $message);
                }
            });
        }
    }
}
