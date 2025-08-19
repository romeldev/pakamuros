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
            'EsPositivo' => 'required|boolean'
        ];

        // Reglas condicionales según el tipo de informe
        $tipoSolicitud = $this->input('IdTipoSolicitud');

        if ($tipoSolicitud == 3) {
            // Reglas para DetalleCervical
            $rules['detallesCervico.IdAnatoMetodoEvaluacion'] = 'integer|required';
            $rules['detallesCervico.IdAnatoOrigenMuestra'] = 'required|integer';
            $rules['detallesCervico.CalidadMuestra'] = 'required|boolean';
            $rules['detallesCervico.MotivoSatis'] = 'required_if:detallesCervico.CalidadMuestra,0|string|min:10|max:255|nullable';
            $rules['detallesCervico.ComponenteEndo'] = 'required_if:detallesCervico.CalidadMuestra,1|boolean|nullable';

            $rules['detallesCervico.Negativo'] = 'required_if:detallesCervico.CalidadMuestra,1|boolean|nullable';
            $rules['detallesCervico.IdAnatoAnormalidades'] = 'required_if:detallesCervico.Negativo,0|integer|nullable';
            $rules['detallesCervico.OtrosHallazgos'] = 'string|min:10|max:255|nullable';
            
            // ✅ Validación para detalleOrganismos (relación hasMany)
            $rules['detallesCervico.IdAnatoOrganismos'] = 'array|nullable'; // Debe ser un array y requerido

            // ✅ Validación para detallesCambiosCel (relación hasMany)
            $rules['detallesCervico.IdAnatoCambiosCelulares'] = 'array|nullable';
        }

        if (in_array($tipoSolicitud, [1, 2, 4, 5, 6])) {
            // Reglas para DetalleCitologia
            $rules['detallesMicro.Diagnosticos'] = 'min:1|required|array';

            $rules['detallesMicro.Descripcion'] = 'required|string|min:10|max:3000';
        }

        return $rules;
    }

}
