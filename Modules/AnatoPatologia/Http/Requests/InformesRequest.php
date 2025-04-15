<?php

namespace Modules\AnatoPatologia\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class InformesRequest extends FormRequest
{
    /**
     * Determina si el usuario tiene autorización
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        $informe = ($model = $this->route('informe'))? $model->IdInforme: 'NULL';

        $rules = [
            // 'IdTipoSolicitud' => 'required|integer',
            'FechaRecepcion' => 'nullable|string',
            'EstadoPro' => 'nullable|integer',
            'IdUsuario' => 'nullable|integer',
            'detallesInf' => 'required|array', // Los detalles deben ser un array
        ];

        // Reglas condicionales según el tipo de informe
        $tipoSolicitud = $this->input('IdTipoSolicitud');

        if ($tipoSolicitud == 3) {
            // Reglas para DetalleCervical
            $rules['detallesInf.Descripcion'] = 'nullable|string|min:10|max:3000';
        }

        if (in_array($tipoSolicitud, [1, 2, 4, 5, 6])) {
            // Reglas para DetalleCitologia

            $rules['detallesInf.Descripcion'] = 'required|string|min:10|max:3000';
        }

        return $rules;
    }

}
