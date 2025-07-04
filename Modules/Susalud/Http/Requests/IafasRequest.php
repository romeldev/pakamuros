<?php

namespace Modules\Susalud\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class IafasRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        $id = ($model = $this->route('iafas'))? $model->ID: 'NULL';

        $rules = [
            // 'Descripcion' => "required|unique:sigh.Diagnosticos,Descripcion,$id,IdDiagnostico",
            'codigo' => "required|unique:SUSALUD_SSTM_IAFAS,CO_IAFASCODE,$id,ID",
            'ruc' => "required|unique:SUSALUD_SSTM_IAFAS,DE_IAFASRUCS,$id,ID",
            'nombre' => 'required',
            'nombreAbreviado' => 'required',
            'host' => 'required',
            'hostContingencia' => 'required',
            'direccion' => 'required',
        ];

        return $rules;
    }

    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }
}
