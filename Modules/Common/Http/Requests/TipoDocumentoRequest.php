<?php

namespace Modules\Common\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class TipoDocumentoRequest extends FormRequest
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
        $id = ($model = $this->route('tipodocumento'))? $model->IdDocIdentidad: 'NULL';

        if ($this->isMethod('post')) {
            // Validación para creación (método POST)
            return [
                'IdDocIdentidad' => 'required|integer|unique:sigh.TiposDocIdentidad,IdDocIdentidad',
                'Descripcion' => 'required|string|max:50|unique:sigh.TiposDocIdentidad,Descripcion',
                'Codigo' => 'nullable|string|min:2|max:6|unique:sigh.TiposDocIdentidad,Codigo',
                'CodigoSUNASA' => 'nullable|integer|min:0|max:20',
                'CodigoHIS' => 'nullable|integer|min:0|max:1',
                'CodigoSIS' => 'nullable|integer|min:0|max:1',
                'CodigoRefCon' => 'nullable|integer|min:0|max:20',
                'CodigoDiabetes' => 'required|integer|min:0|max:1',
                'CodigoPKC' => 'nullable|integer|min:2|max:6|unique:sigh.TiposDocIdentidad,CodigoPKC',
                'CodigoSuSalud' => 'nullable|integer|min:0|max:20',
            ];
        }

        if ($this->isMethod('put') || $this->isMethod('patch')) {
            // Validación para actualización (método PUT o PATCH)
            return [
                'Descripcion' => 'required|string|max:50|unique:sigh.TiposDocIdentidad,Descripcion,' . $id.',IdDocIdentidad',
                'Codigo' => 'nullable|string|min:2|max:6|unique:sigh.TiposDocIdentidad,Codigo,' . $id.',IdDocIdentidad',
                'CodigoSUNASA' => 'nullable|integer|min:0|max:20',
                'CodigoHIS' => 'nullable|integer|min:0|max:1',
                'CodigoSIS' => 'nullable|integer|min:0|max:1',
                'CodigoRefCon' => 'nullable|integer|min:0|max:20',
                'CodigoDiabetes' => 'required|integer|min:0|max:1',
                'CodigoPKC' => 'nullable|integer|min:2|max:6|unique:sigh.TiposDocIdentidad,CodigoPKC,' . $id.',IdDocIdentidad',
                'CodigoSuSalud' => 'nullable|integer|min:0|max:20',

            ];
        }

        return [];
    }
}
