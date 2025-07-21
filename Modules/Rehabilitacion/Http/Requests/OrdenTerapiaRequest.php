<?php

namespace Modules\Rehabilitacion\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Modules\Rehabilitacion\Models\OrdenTerapia;

class OrdenTerapiaRequest extends FormRequest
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
        $id = ($model = $this->route('ordenTerapia'))? $model->IdOrdenTerapia:'NULL';
        $table = OrdenTerapia::tableName();

        $rules = [
            'IdAtencion' => 'required|integer',
            'IdServicio' => 'required|integer',
            'IdMedico' => 'required|integer',
            'Fecha' => 'required|date',
            'Estado' => 'required|integer',

            'Cantidad' => 'required|integer',
            'Frecuencia' => 'required',
            'Indicaciones' => 'required',
            'IdTerapia' => "required|integer|unique:$table,IdTerapia,$id,IdOrdenTerapia,IdAtencion,$this->IdAtencion",
            'Procedimientos' => "required|array|min:1",
            'Procedimientos.*.IdProcedimiento' => "required|integer|gt:0",
            'Procedimientos.*.Precio' => "required|numeric|gt:0",
        ];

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
