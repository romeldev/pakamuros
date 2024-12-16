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
        $id = ($model = $this->route('cajaCaja'))? $model->IdCaja: 'NULL';

        $rules = [
            'Codigo' => 'required|string|unique:sigh.CajaCaja,Codigo,'.$id.',IdCaja',
            'Descripcion' => 'required|string',
            // |unique:sigh.CajaCaja,Descripcion,'.$id.',IdCaja',

            'loginPC' => 'nullable|string',
            'ImpresoraDefault' => 'nullable|string',
            'Impresora2' => 'nullable|string',

            'idTipoComprobante' => 'required',

            'SerieImpresoraDefault' => 'nullable|string',
            'SerieImpresora2' => 'nullable|string',

        ];

        return $rules;
    }
}
