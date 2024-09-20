<?php

namespace Modules\Common\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class NumeroDocumentoRequest extends FormRequest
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
        $id = ($model = $this->route('nroDocumento'))? $model->idNumDocumento: 'NULL';

        $rules = [
            'IdCajaCaja' => 'required',
            'IdTipoComprobante' => 'required',
            'nroSerie' => 'required|string',
            'nroDocumento' => 'required|unique:caja_numero_documento,nroDocumento,'.$id.',idNumDocumento',

            'nroDocInicial' => 'nullable|string',
            'nroDocFinal' => 'nullable|string',
            'seImprime' => 'nullable|string',
            'facturaSinIGV' => 'required|string',

        ];

        return $rules;
    }
}
