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
        // $tipoSolicitud = $this->input('IdTipoSolicitud');

        // if ($tipoSolicitud == 3) {
        //     // Reglas para DetalleCervical
        //     $rules['detallesInf.MetodoEva'] = 'required|string|max:255';
        //     $rules['detallesInf.OrigenMuestra'] = 'required|string|max:255';
        //     $rules['detallesInf.CalidadMuestra'] = 'required|string|max:255';
        //     $rules['detallesInf.Interpretacion'] = 'required|string|max:255';
        //     $rules['detallesInf.OtrosHallazgos'] = 'required|string|max:255';
        // }

        // if (in_array($tipoSolicitud, [1, 2, 4, 5])) {
        //     // Reglas para DetalleCitologia
        //     $rules['detallesInf.Diagnosticos'] = 'min:1|required|array';


        //     $rules['detallesInf.DescripcionMicro'] = 'required|string|max:255';
        //     $rules['detallesInf.DescripcionMacro'] = 'required|string|max:255';
        // }
        // if (($tipoSolicitud == 6)) {
        //     // Reglas para DetalleCitologia
        //     $rules['detallesInf.Diagnosticos'] = 'min:1|required|array';


        //     $rules['detallesInf.DescripcionMicro'] = 'nullable|string|max:255';
        //     $rules['detallesInf.DescripcionMacro'] = 'nullable|string|max:255';
        // }

        return $rules;
    }

}
