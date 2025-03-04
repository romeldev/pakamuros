<?php

namespace Modules\Docencia\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ConsentimientoRequest extends FormRequest
{

    public function rules()
    {   
        $id  = ($model = $this->route('consentimiento'))? $model->IdConsentimiento: 'NULL';
        $rules = [
            //'IdPuntoCarga' => 'required|numeric|unique:sigh.FactPuntosCarga,IdPuntoCarga,' . $id.',IdPuntoCarga',
            'Cuenta'       => 'required|numeric',
            'IdAtencion'   => 'required|numeric',
            'IdServicio'   => 'required|numeric',
            'IdPaciente'   => 'required|numeric',
            'IdTipoEdad'   => 'required|numeric',
            'Edad'         => 'required|numeric',
            'Fecha'        => 'required',
            'Hora'         => 'required',
            'TipoRepresentante' => 'required',
            'IdTipoDocRepresentante' => 'required',
            'NroDocRepresentante' => 'required',
            'ApellidosNombreRepresentante' => 'required',
            'Autorizado' => 'required',
            'IdTipoConsentimiento' => 'required',

        ];
        return $rules;
    }


    public function authorize()
    {
        return true;
    }
}
