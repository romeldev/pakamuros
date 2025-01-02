<?php

namespace Modules\Docencia\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RevocarConsentimientoRequest extends FormRequest
{

    public function rules()
    {   
        $rules = [
            'IdConsentimiento'          => 'required|numeric',
            'TipoRepresentanteRev'      => 'required|numeric',
            'IdTipoDocRepresentanteRev' => 'required|numeric',
            'NroDocRepresentanteRev'    => 'required',
            'ApellidosNombreRepresentanteRev'   => 'required',
            //'IdUsuarioRev' => 'required|numeric',

        ];
        return $rules;
    }


    public function authorize()
    {
        return true;
    }
}
