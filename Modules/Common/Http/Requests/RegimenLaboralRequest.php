<?php

namespace Modules\Common\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Modules\Common\Models\RegimenLaboral;

class RegimenLaboralRequest extends FormRequest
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
        $id = ($model = $this->route('regimenlaboral'))? $model->IdRegimenLaboral: 'NULL';

        $rules = [

            'Descripcion' => 'required|string|max:100|unique:sigh.RegimenLaboral,Descripcion,' . $id.',IdRegimenLaboral',
            'Estado' => [
                'required',
                'boolean',
                function ($attribute, $value, $fail) use ($id) {
                    // Si se está intentando desactivar el estado
                    if ($value === false && $id) {
                        $condicionLaboral = RegimenLaboral::find($id);

                        if ($condicionLaboral && $condicionLaboral->condicionLaboral()->exists()) {
                            $fail('El Régimen laboral ya tiene Condiones Laborales asignadas.');
                        }
                    }
                },
            ],
            'Codigo' => 'string|min:2|max:6|required',

        ];

        return $rules;
    }
}
