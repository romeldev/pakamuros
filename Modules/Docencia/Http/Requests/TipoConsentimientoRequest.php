<?php

namespace Modules\Docencia\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class TipoConsentimientoRequest extends FormRequest
{

    public function rules()
    {   
        $id  = ($model = $this->route('tipo-consentimiento'))? $model->Id: 'NULL';
        $rules = [
            //'IdPuntoCarga' => 'required|numeric|unique:sigh.FactPuntosCarga,IdPuntoCarga,' . $id.',IdPuntoCarga',
            'Descripcion'  => 'required',
            'Abreviatura'  => 'required',

        ];
        return $rules;
    }


    public function authorize()
    {
        return true;
    }
}
