<?php

namespace Modules\General\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class DiagnosticoRequest extends FormRequest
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
        $id = ($model = $this->route('diagnostico'))? $model->IdDiagnostico: 'NULL';

        $rules = [
            'Descripcion' => "required|unique:sigh.Diagnosticos,Descripcion,$id,IdDiagnostico",
            'IdCapitulo' => "required|integer",
            'IdGrupo' => "required|integer",
            'IdCategoria' => "required|integer",
            'CodigoCIE10' => "required|unique:sigh.Diagnosticos,CodigoCIE10,$id,IdDiagnostico",
            'CodigoHis' => "nullable|exists:ActividadesHis,Codigo"
            // 'FechaInicioVigencia' => "required|date|before_or_equal:now",
        ];

        return $rules;
    }
}
