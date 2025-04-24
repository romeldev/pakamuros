<?php

namespace Modules\AnatoPatologia\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ResultadoRequest extends FormRequest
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
            'detallesCervico' => 'required|array', // Los detalles deben ser un array
        ];

        // Reglas condicionales según el tipo de informe
        $tipoSolicitud = $this->input('IdTipoSolicitud');

        if (in_array($tipoSolicitud, [3])) {
            // Reglas para DetalleCitologia
            $rules['detallesCervico.IdAnatoMetodoEvaluacion'] = 'integer|required';
            $rules['detallesCervico.OrigenMuestra'] = 'required|string';
            $rules['detallesCervico.CalidadMuestra'] = 'required|boolean';
            $rules['detallesCervico.MotivoSatis'] = 'required_if:detallesCervico.CalidadMuestra,0|string|min:10|max:255|nullable';
            $rules['detallesCervico.ComponenteEndo'] = 'required_if:detallesCervico.CalidadMuestra,1|boolean|nullable';

            $rules['detallesCervico.IdAnatoAnormalidades'] = 'required|integer';
            $rules['detallesCervico.OtrosHallazgos'] = 'required_if:detallesCervico.IdAnatoAnormalidades,12|string|min:10|max:255|nullable';

            // ✅ Validación para detalleOrganismos (relación hasMany)
            $rules['detallesCervico.IdAnatoOrganismos'] = 'array|required|min:1'; // Debe ser un array y requerido

            // ✅ Validación para detallesCambiosCel (relación hasMany)
            $rules['detallesCervico.IdAnatoCambiosCelulares'] = 'array|required|min:1';
        }

        return $rules;
    }

}
