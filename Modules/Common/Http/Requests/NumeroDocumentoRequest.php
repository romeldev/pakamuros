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
        // $id = ($model = $this->route('numerodocumento'))? $model->idNroDocumento: 'NULL';

        $rules = [
            'IdCaja' => 'required|integer',
            'IdTipoComprobante' => 'required|integer',
            'NroSerie' => 'required|string|max:4',
            'NroDocumento' => 'required',

            'NroDocumentoInicial' => 'nullable|string|max:12',
            'NroDocumentoFinal' => 'nullable|string|max:12',
            'SeImprime' => 'nullable|boolean',
            'FacturaSinIGV' => 'nullable|boolean',

        ];

        return $rules;
    }
}
