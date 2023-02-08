<?php

namespace Modules\Emergencia\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AlergiaRequest extends FormRequest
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
        $id = ($model = $this->route('alergia'))? $model->IdAlergia: 'NULL';

        $rules = [
            'IdPaciente' => 'required|integer',
            'Descripcion' => "required:unique:alergias,Descripcion,$id,IdAlergia,IdPaciente,$this->IdPaciente",
            'Respuesta' => 'required|in:SI,NO,NO ESPECIFICA',
        ];
        return $rules;
    }
}
