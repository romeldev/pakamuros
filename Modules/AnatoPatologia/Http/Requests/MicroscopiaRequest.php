<?php

namespace Modules\AnatoPatologia\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class MicroscopiaRequest extends FormRequest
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
        // $informe = ($model = $this->route('microscopia'))? $model->IdInforme: 'NULL';

        $rules = [
            // 'IdTipoSolicitud' => 'required|integer',
            'FechaRecepcion' => 'nullable|string',
            'EstadoPro' => 'nullable|integer',
            'IdUsuario' => 'nullable|integer',
            'detallesMicro' => 'required|array', // Los detalles deben ser un array
        ];

        // Reglas condicionales según el tipo de informe
        $tipoSolicitud = $this->input('IdTipoSolicitud');

        if (in_array($tipoSolicitud, [1, 2, 3, 4, 5, 6])) {
            // Reglas para DetalleCitologia
            $rules['detallesMicro.Diagnosticos'] = 'min:1|required|array';

            $rules['detallesMicro.Descripcion'] = 'required|string|min:10|max:255';
        }

        return $rules;
    }

}
