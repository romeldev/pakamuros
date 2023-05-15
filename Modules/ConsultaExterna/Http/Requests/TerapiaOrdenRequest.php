<?php

namespace Modules\ConsultaExterna\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Modules\ConsultaExterna\Models\TerapiaOrden;

class TerapiaOrdenRequest extends FormRequest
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
        $id = ($model = $this->route('terapiaOrden'))? $model->IdOrden:'NULL';
        $table = TerapiaOrden::tableName();

        $rules = [
            'IdAtencion' => 'required|integer',
            'IdServicio' => 'required|integer',
            'IdMedico' => 'required|integer',
            'Fecha' => 'required|date',
            'Estado' => 'required|integer',

            'Cantidad' => 'required|integer',
            'Frecuencia' => 'required',
            'Indicaciones' => 'required',
            'IdTipoTerapia' => "required|integer|unique:$table,IdTipoTerapia,$id,IdOrden,IdAtencion,$this->IdAtencion",
            'IdTerapia' => "required|integer",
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
