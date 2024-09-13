<?php

namespace Modules\Common\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CajaCajaRequest extends FormRequest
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
        $id = ($model = $this->route('cajaCaja'))? $model->idcaja: 'NULL';

        $rules = [
            'codigo' => 'nullable|string',
            'descripcion' => 'required|unique:caja_caja,descripcion,'.$id.',idcaja',

            'loginPC' => 'nullable|string',
            'impresoraDefault' => 'nullable|string',
            'impresora2' => 'nullable|string',

            'IdTipoComprobante' => 'required',

            'serieImpresoraDefault' => 'nullable|string',
            'serieImpresora2' => 'nullable|string',

        ];

        return $rules;
    }
}
